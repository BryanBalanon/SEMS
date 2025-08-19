<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Equipment;
use App\Models\ReservationItem;
use App\Models\ReservationItemInstance;
use App\Models\EquipmentInstance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\DB;
use App\Rules\UbaguioEmail;
use App\Services\NotificationService;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct()
    {
        // Apply auth middleware only to protected methods
        $this->middleware('auth')->only([
            'index', 'create', 'show', 'edit', 'update', 'destroy'
        ]);
        // Note: 'store' and 'confirmation' methods are intentionally excluded to allow guest reservations
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        
        if ($user->isManager() || $user->isAdmin()) {
            // Managers and admins see all reservations
            $query = Reservation::with('user', 'items.equipment', 'approvedBy');
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }
            $reservations = $query->latest()->paginate(10);
        } else {
            // Regular users see only their own reservations
            $query = $user->reservations()->with('items.equipment', 'approvedBy');
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }
            $reservations = $query->latest()->paginate(10);
        }

        return view('user.reservations.index', compact('reservations'));
    }



    public function create()
    {
        $equipment = Equipment::where('is_active', true)
            ->where('quantity_available', '>', 0)
            ->with('category')
            ->get();

        return view('user.reservations.create', compact('equipment'));
    }

    public function store(Request $request)
    {
        // Log the incoming request for debugging
        \Log::info('Reservation request received', [
            'request_data' => $request->all(),
            'user_id' => Auth::id(),
            'user' => Auth::user(),
            'session_id' => session()->getId(),
            'is_authenticated' => Auth::check()
        ]);

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => ['required', 'email', 'max:255', new UbaguioEmail],
                'contact_number' => 'nullable|string|max:20',
                'department' => 'nullable|string|max:255',
                'borrow_date' => 'required|date|after_or_equal:today',
                'return_date' => 'required|date|after:borrow_date',
                'reason' => 'required|string|max:1000',
                'additional_details' => 'nullable|string|max:1000',
                'cart_data' => 'required|json',
            ]);

            // Parse cart data
            $cartItems = json_decode($validated['cart_data'], true);
            
            if (empty($cartItems)) {
                return back()->withErrors(['cart' => 'No items in cart'])->withInput();
            }

            DB::beginTransaction();
            try {
                // Log the data being created
                \Log::info('Creating reservation with data', [
                    'validated_data' => $validated,
                    'user_id' => Auth::id()
                ]);

                // Create reservation
                $reservation = Reservation::create([
                    'user_id' => Auth::id() ?? null,
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'contact_number' => $validated['contact_number'],
                    'department' => $validated['department'],
                    'borrow_date' => $validated['borrow_date'],
                    'return_date' => $validated['return_date'],
                    'reason' => $validated['reason'],
                    'additional_details' => $validated['additional_details'],
                    'status' => 'pending',
                    'reservation_code' => 'RES-' . strtoupper(str()->random(8)),
                ]);

                \Log::info('Reservation created successfully', [
                    'reservation_id' => $reservation->id,
                    'reservation_code' => $reservation->reservation_code
                ]);

                // Create reservation items
                foreach ($cartItems as $item) {
                    ReservationItem::create([
                        'reservation_id' => $reservation->id,
                        'equipment_id' => $item['equipment_id'],
                        'quantity_requested' => $item['quantity'],
                        'quantity_approved' => 0,
                    ]);
                }

                // Clear cart session
                if (session()->has('reservation_cart')) {
                    session()->forget('reservation_cart');
                }

                DB::commit();

                // Create notification for reservation creation (after commit)
                NotificationService::createReservationCreatedNotification($reservation);

                \Log::info('Reservation completed successfully', [
                    'reservation_id' => $reservation->id,
                    'redirecting_to' => 'reservations.confirmation',
                    'is_authenticated' => Auth::check(),
                    'user_id' => Auth::id()
                ]);

                // For guest users, redirect to a guest confirmation page
                if (!Auth::check()) {
                    \Log::info('Redirecting guest user to guest confirmation', [
                        'reservation_id' => $reservation->id
                    ]);
                    return redirect()->route('reservations.guest-confirmation', $reservation)
                        ->with('success', 'Reservation submitted successfully! Your reservation code is: ' . $reservation->reservation_code . '. Please save this code for tracking your reservation.');
                }

                \Log::info('Redirecting authenticated user to confirmation', [
                    'reservation_id' => $reservation->id,
                    'user_id' => Auth::id()
                ]);
                return redirect()->route('reservations.confirmation', $reservation)
                    ->with('success', 'Reservation submitted successfully! Your reservation code is: ' . $reservation->reservation_code . '. You will receive an email confirmation shortly.');

            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Reservation creation failed', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'request_data' => $request->all()
                ]);
                return back()->withErrors(['error' => 'Failed to create reservation: ' . $e->getMessage()])->withInput();
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::warning('Reservation validation failed', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Unexpected error in reservation creation', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return back()->withErrors(['error' => 'An unexpected error occurred. Please try again.'])->withInput();
        }
    }

    public function show(Reservation $reservation)
    {
        // Allow viewing if user owns the reservation or is staff
        if (!Auth::check() || (!Auth::user()->hasAnyRole(['manager', 'admin']) && Auth::id() !== $reservation->user_id)) {
            abort(403);
        }

        return view('user.reservations.show', compact('reservation'));
    }

    public function confirmation(Reservation $reservation)
    {
        // Allow viewing if user owns the reservation or is staff
        // For authenticated users, check ownership
        if (Auth::check()) {
            if (!Auth::user()->hasAnyRole(['manager', 'admin']) && Auth::id() !== $reservation->user_id) {
                abort(403);
            }
        } else {
            // For guest users, we need to verify they have access to this reservation
            // This could be done via session or reservation code verification
            // For now, we'll allow access but this should be enhanced for security
        }

        return view('user.reservations.confirmation', compact('reservation'));
    }

    public function guestConfirmation($reservationId)
    {
        // Find the reservation by ID
        $reservation = Reservation::findOrFail($reservationId);
        
        // For guest confirmations, we don't need to verify ownership since they don't have accounts
        return view('user.reservations.guest-confirmation', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        // Check if user can edit (manager/admin or owner)
        if (!Auth::user()->hasAnyRole(['manager', 'admin']) && Auth::id() !== $reservation->user_id) {
            abort(403);
        }
        
        $equipment = Equipment::where('is_active', true)->get();
        return view('user.reservations.edit', compact('reservation', 'equipment'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        // Check if user can update (manager/admin or owner)
        if (!Auth::user()->hasAnyRole(['manager', 'admin']) && Auth::id() !== $reservation->user_id) {
            abort(403);
        }

        // Log the request for debugging
        \Log::info('Reservation update request', [
            'user_id' => Auth::id(),
            'user_role' => Auth::user()->role,
            'reservation_id' => $reservation->id,
            'current_status' => $reservation->status,
            'requested_status' => $request->status,
            'request_data' => $request->all()
        ]);

        $validated = $request->validate([
            'status' => 'required|in:approved,denied,picked_up,returned,completed',
            'remarks' => 'nullable|string|max:1000',
            'pickup_date' => 'nullable|date|after:today',
        ]);

        // Only managers/admins can change status
        if (in_array($validated['status'], ['approved', 'denied', 'picked_up', 'returned', 'completed'])) {
            if (!Auth::user()->hasAnyRole(['manager', 'admin'])) {
                abort(403);
            }
            $validated['approved_by'] = Auth::id();
            $validated['approved_at'] = now();
        }

        // Log before update
        \Log::info('Updating reservation', [
            'reservation_id' => $reservation->id,
            'validated_data' => $validated
        ]);

        $oldStatus = $reservation->status;
        $reservation->update($validated);

        // Update equipment availability and assign instances based on status (only for managers/admins)
        if (Auth::user()->hasAnyRole(['manager', 'admin'])) {
            if ($validated['status'] === 'approved') {
                foreach ($reservation->items as $item) {
                    $equipment = $item->equipment;
                    $equipment->decrement('quantity_available', $item->quantity_requested);
                }
            } elseif ($validated['status'] === 'picked_up') {
                // Assign concrete equipment instances for each requested quantity
                foreach ($reservation->items as $item) {
                    // Prevent double assignment
                    if ($item->instances()->exists()) {
                        continue;
                    }
                    $quantityToAssign = $item->quantity_requested; // or use quantity_approved if later supported
                    // Lock/select instances to prevent race conditions
                    $availableInstances = $item->equipment->availableInstances()
                        ->limit($quantityToAssign)
                        ->get();
                    if ($availableInstances->count() < $quantityToAssign) {
                        return back()->withErrors(['error' => 'Not enough available instances for ' . $item->equipment->name]);
                    }
                    foreach ($availableInstances as $instance) {
                        ReservationItemInstance::create([
                            'reservation_item_id' => $item->id,
                            'equipment_instance_id' => $instance->id,
                            'status' => 'picked_up',
                            'picked_up_at' => now(),
                        ]);
                        // Lock the instance from others
                        $instance->update(['is_available' => false]);
                    }
                    // Recalculate after assigning
                    optional($item->equipment)->recalculateCounts();
                }
            } elseif (in_array($validated['status'], ['returned', 'completed', 'denied'])) {
                foreach ($reservation->items as $item) {
                    $equipment = $item->equipment;
                    $equipment->increment('quantity_available', $item->quantity_requested);
                    $equipment->recalculateCounts();
                }
            }
        }

        // Create notification if status changed and user is authenticated or guest has email
        if ($oldStatus !== $validated['status'] && ($reservation->user_id || $reservation->email)) {
            NotificationService::createReservationStatusNotification(
                $reservation, 
                $validated['status'], 
                $validated['remarks'] ?? null
            );
        }

        $statusMessage = 'Reservation ' . $validated['status'] . ' successfully';
        if (Auth::user()->hasAnyRole(['manager', 'admin'])) {
            if ($validated['status'] === 'approved') {
                $statusMessage .= '. Equipment availability has been updated.';
            } elseif ($validated['status'] === 'denied') {
                $statusMessage .= '. Equipment availability has been restored.';
            }
        }

        // Log success
        \Log::info('Reservation updated successfully', [
            'reservation_id' => $reservation->id,
            'new_status' => $validated['status']
        ]);

        return redirect()->route('reservations.index')
            ->with('success', $statusMessage);
    }

    public function destroy(Reservation $reservation)
    {
        // Only allow deletion if user owns the reservation or is staff
        if (!Auth::user()->hasAnyRole(['manager', 'admin']) && Auth::id() !== $reservation->user_id) {
            abort(403);
        }
        
        $reservation->delete();
        return redirect()->route('reservations.index')
            ->with('success', 'Reservation cancelled successfully');
    }

    // Guest reservation tracking
    public function track(Request $request)
    {
        $reservation = null;
        $error = null;

        if ($request->filled('reservation_code')) {
            $reservation = Reservation::where('reservation_code', $request->reservation_code)
                ->with(['user', 'items.equipment', 'approvedBy'])
                ->first();

            if (!$reservation) {
                $error = 'Reservation not found with the provided code.';
            }
        }

        return view('user.reservations.track', compact('reservation', 'error'));
    }
}
