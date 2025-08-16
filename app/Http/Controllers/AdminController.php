<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\User;
use App\Models\MaintenanceRecord;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('can:admin');
    }

    public function dashboard()
    {
        $stats = [
            'total_equipment' => Equipment::count(),
            'available_equipment' => Equipment::where('quantity_available', '>', 0)->count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'overdue_maintenance' => Equipment::where('next_maintenance_date', '<', now())->count(),
            'total_users' => User::count(),
            'active_reservations' => Reservation::whereIn('status', ['approved', 'picked_up'])->count(),
        ];

        $recent_reservations = Reservation::with('user', 'items.equipment')
            ->latest()
            ->limit(5)
            ->get();

        $overdue_maintenance = Equipment::where('next_maintenance_date', '<', now())
            ->with('category')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_reservations', 'overdue_maintenance'));
    }

    public function reservations(Request $request)
    {
        $query = Reservation::with(['user', 'items.equipment']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->user . '%')
                  ->orWhere('email', 'like', '%' . $request->user . '%');
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $reservations = $query->latest()->paginate(15);

        return view('admin.reservations.index', compact('reservations'));
    }

    public function showReservation(Reservation $reservation)
    {
        $reservation->load(['user', 'items.equipment', 'items.equipment.category']);
        return view('admin.reservations.show', compact('reservation'));
    }

    public function updateReservation(Request $request, Reservation $reservation)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,denied,picked_up,returned,completed',
            'remarks' => 'nullable|string|max:500',
            'pickup_date' => 'nullable|date|after:today',
        ]);

        $oldStatus = $reservation->status;
        
        $reservation->update([
            'status' => $request->status,
            'remarks' => $request->remarks,
            'pickup_date' => $request->pickup_date,
            'approved_by' => Auth::id(),
        ]);

        // Update equipment availability
        if ($request->status === 'approved') {
            foreach ($reservation->items as $item) {
                $equipment = $item->equipment;
                $equipment->decrement('quantity_available', $item->quantity_requested);
            }
        } elseif (in_array($request->status, ['returned', 'completed', 'denied'])) {
            foreach ($reservation->items as $item) {
                $equipment = $item->equipment;
                $equipment->increment('quantity_available', $item->quantity_requested);
            }
        }

        // Create notification if status changed and user is authenticated
        if ($oldStatus !== $request->status && $reservation->user_id) {
            NotificationService::createReservationStatusNotification(
                $reservation, 
                $request->status, 
                $request->remarks ?? null
            );
        }

        return redirect()->route('admin.reservations.show', $reservation)
            ->with('success', 'Reservation updated successfully');
    }

    public function users(Request $request)
    {
        $query = User::withCount(['reservations', 'wishlists']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:user,manager,admin',
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User role updated successfully');
    }

    public function reports()
    {
        // Equipment utilization report
        $equipmentUtilization = Equipment::with('category')
            ->select('id', 'name', 'category_id', 'quantity_total', 'quantity_available', 'wishlist_count')
            ->get()
            ->map(function ($equipment) {
                $utilization = $equipment->quantity_total > 0 
                    ? (($equipment->quantity_total - $equipment->quantity_available) / $equipment->quantity_total) * 100 
                    : 0;
                
                return [
                    'name' => $equipment->name,
                    'category' => $equipment->category->name,
                    'total' => $equipment->quantity_total,
                    'available' => $equipment->quantity_available,
                    'utilization' => round($utilization, 2),
                    'wishlist_count' => $equipment->wishlist_count,
                ];
            })
            ->sortByDesc('utilization');

        // Most wishlisted equipment
        $mostWishlisted = Equipment::with('category')
            ->where('wishlist_count', '>', 0)
            ->orderBy('wishlist_count', 'desc')
            ->limit(10)
            ->get();

        // Monthly reservation trends
        $monthlyTrends = Reservation::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.reports', compact('equipmentUtilization', 'mostWishlisted', 'monthlyTrends'));
    }

    public function maintenance()
    {
        $overdue_maintenance = Equipment::where('next_maintenance_date', '<', now())
            ->with('category')
            ->get();

        $upcoming_maintenance = Equipment::where('next_maintenance_date', '>=', now())
            ->where('next_maintenance_date', '<=', now()->addDays(30))
            ->with('category')
            ->get();

        return view('admin.maintenance.index', compact('overdue_maintenance', 'upcoming_maintenance'));
    }

    public function systemSettings()
    {
        $categories = \App\Models\EquipmentCategory::all();
        $system_settings = [
            'max_reservation_days' => config('sems.max_reservation_days', 7),
            'auto_approval' => config('sems.auto_approval', false),
            'maintenance_reminder_days' => config('sems.maintenance_reminder_days', 7),
        ];

        return view('admin.settings.index', compact('categories', 'system_settings'));
    }
}
