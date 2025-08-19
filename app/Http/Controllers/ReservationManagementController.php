<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Equipment;
use App\Models\User;
use App\Models\EquipmentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\NotificationService;

class ReservationManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('can:manager');
    }

    public function index(Request $request)
    {
        $query = Reservation::with(['user', 'items.equipment', 'approvedBy']);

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

        if ($request->filled('equipment')) {
            $query->whereHas('items.equipment', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->equipment . '%');
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('items.equipment.category', function ($q) use ($request) {
                $q->where('id', $request->category);
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('borrow_date_from')) {
            $query->whereDate('borrow_date', '>=', $request->borrow_date_from);
        }

        if ($request->filled('borrow_date_to')) {
            $query->whereDate('borrow_date', '<=', $request->borrow_date_to);
        }

        $reservations = $query->latest()->paginate(15);
        $categories = EquipmentCategory::orderBy('name')->get();
        $equipment = Equipment::orderBy('name')->get();

        // Get statistics
        $totalReservations = Reservation::count();
        $pendingReservations = Reservation::where('status', 'pending')->count();
        $approvedReservations = Reservation::where('status', 'approved')->count();
        $deniedReservations = Reservation::where('status', 'denied')->count();
        $pickedUpReservations = Reservation::where('status', 'picked_up')->count();
        $returnedReservations = Reservation::where('status', 'returned')->count();
        $completedReservations = Reservation::where('status', 'completed')->count();

        return view('reservation-management.index', compact(
            'reservations', 
            'categories', 
            'equipment', 
            'totalReservations',
            'pendingReservations',
            'approvedReservations',
            'deniedReservations',
            'pickedUpReservations',
            'returnedReservations',
            'completedReservations'
        ));
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['user', 'items.equipment.category', 'approvedBy']);
        
        return view('reservation-management.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $reservation->load(['user', 'items.equipment']);
        $equipment = Equipment::where('is_active', true)->get();
        
        return view('reservation-management.edit', compact('reservation', 'equipment'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,denied,picked_up,returned,completed',
            'remarks' => 'nullable|string|max:1000',
            'pickup_date' => 'nullable|date|after:today',
            'approved_quantity' => 'nullable|array',
            'approved_quantity.*' => 'integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $oldStatus = $reservation->status;
            
            // Update reservation
            $reservation->update([
                'status' => $validated['status'],
                'remarks' => $validated['remarks'],
                'pickup_date' => $validated['pickup_date'],
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            // Update approved quantities if provided
            if ($request->filled('approved_quantity')) {
                foreach ($request->approved_quantity as $itemId => $quantity) {
                    $item = $reservation->items()->find($itemId);
                    if ($item) {
                        $item->update(['quantity_approved' => $quantity]);
                    }
                }
            }

            // Update equipment availability based on status
            if ($validated['status'] === 'approved') {
                foreach ($reservation->items as $item) {
                    $equipment = $item->equipment;
                    $approvedQuantity = $item->quantity_approved ?? $item->quantity_requested;
                    $equipment->decrement('quantity_available', $approvedQuantity);
                }
            } elseif (in_array($validated['status'], ['returned', 'completed', 'denied'])) {
                foreach ($reservation->items as $item) {
                    $equipment = $item->equipment;
                    $approvedQuantity = $item->quantity_approved ?? $item->quantity_requested;
                    $equipment->increment('quantity_available', $approvedQuantity);
                }
            }

            // Create notification if status changed and user is authenticated
            if ($oldStatus !== $validated['status'] && $reservation->user_id) {
                \Log::info("Status changed from {$oldStatus} to {$validated['status']} for reservation {$reservation->reservation_code}");
                NotificationService::createReservationStatusNotification(
                    $reservation, 
                    $validated['status'], 
                    $validated['remarks'] ?? null
                );
            } elseif ($oldStatus !== $validated['status']) {
                // For guest reservations
                \Log::info("Status changed from {$oldStatus} to {$validated['status']} for guest reservation {$reservation->reservation_code} (Email: {$reservation->email})");
                NotificationService::createReservationStatusNotification(
                    $reservation, 
                    $validated['status'], 
                    $validated['remarks'] ?? null
                );
            }

            DB::commit();

            $statusMessage = 'Reservation ' . $validated['status'] . ' successfully';
            if (in_array($validated['status'], ['approved', 'denied', 'returned', 'completed'])) {
                $statusMessage .= '. Equipment availability has been updated.';
            }

            return redirect()->route('reservation-management.show', $reservation)
                ->with('success', $statusMessage);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update reservation: ' . $e->getMessage()]);
        }
    }

    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'reservation_ids' => 'required|array',
            'reservation_ids.*' => 'exists:reservations,id',
            'status' => 'required|in:approved,denied,picked_up,returned,completed',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $reservationIds = $validated['reservation_ids'];
        $status = $validated['status'];
        $remarks = $validated['remarks'];

        DB::beginTransaction();
        try {
            $reservations = Reservation::whereIn('id', $reservationIds)->get();

            foreach ($reservations as $reservation) {
                $oldStatus = $reservation->status;
                
                $reservation->update([
                    'status' => $status,
                    'remarks' => $remarks,
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);

                // Update equipment availability
                if ($status === 'approved') {
                    foreach ($reservation->items as $item) {
                        $equipment = $item->equipment;
                        $approvedQuantity = $item->quantity_approved ?? $item->quantity_requested;
                        $equipment->decrement('quantity_available', $approvedQuantity);
                    }
                } elseif (in_array($status, ['returned', 'completed', 'denied'])) {
                    foreach ($reservation->items as $item) {
                        $equipment = $item->equipment;
                        $approvedQuantity = $item->quantity_approved ?? $item->quantity_requested;
                        $equipment->increment('quantity_available', $approvedQuantity);
                    }
                }

                // Create notification if status changed
                if ($oldStatus !== $status && $reservation->user_id) {
                    \Log::info("Bulk update: Status changed from {$oldStatus} to {$status} for reservation {$reservation->reservation_code}");
                    NotificationService::createReservationStatusNotification(
                        $reservation, 
                        $status, 
                        $remarks
                    );
                } elseif ($oldStatus !== $status) {
                    // For guest reservations
                    \Log::info("Bulk update: Status changed from {$oldStatus} to {$status} for guest reservation {$reservation->reservation_code} (Email: {$reservation->email})");
                    NotificationService::createReservationStatusNotification(
                        $reservation, 
                        $status, 
                        $remarks
                    );
                }
            }

            DB::commit();

            return redirect()->route('reservation-management.index')
                ->with('success', 'Updated ' . count($reservationIds) . ' reservations successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update reservations: ' . $e->getMessage()]);
        }
    }

    public function destroy(Reservation $reservation)
    {
        // Check if reservation can be deleted
        if (in_array($reservation->status, ['approved', 'picked_up'])) {
            return back()->withErrors(['error' => 'Cannot delete approved or active reservations']);
        }

        $reservation->delete();

        return redirect()->route('reservation-management.index')
            ->with('success', 'Reservation deleted successfully');
    }

    public function calendar()
    {
        $reservations = Reservation::with(['user', 'items.equipment'])
            ->whereIn('status', ['approved', 'picked_up'])
            ->get()
            ->map(function ($reservation) {
                return [
                    'id' => $reservation->id,
                    'title' => $reservation->user ? $reservation->user->name : $reservation->name,
                    'start' => $reservation->borrow_date,
                    'end' => $reservation->return_date,
                    'status' => $reservation->status,
                    'url' => route('reservation-management.show', $reservation),
                ];
            });

        return view('reservation-management.calendar', compact('reservations'));
    }

    public function reports(Request $request)
    {
        $year = $request->filled('year') ? $request->year : date('Y');
        $month = $request->filled('month') ? $request->month : null;

        $query = Reservation::query();

        if ($month) {
            $query->whereYear('created_at', $year)->whereMonth('created_at', $month);
        } else {
            $query->whereYear('created_at', $year);
        }

        // Monthly trends
        $monthlyTrends = Reservation::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Status distribution
        $statusDistribution = $query->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        // Equipment popularity
        $equipmentPopularity = Equipment::with('category')
            ->withCount(['reservationItems' => function ($q) use ($year, $month) {
                if ($month) {
                    $q->whereHas('reservation', function ($r) use ($year, $month) {
                        $r->whereYear('created_at', $year)->whereMonth('created_at', $month);
                    });
                } else {
                    $q->whereHas('reservation', function ($r) use ($year) {
                        $r->whereYear('created_at', $year);
                    });
                }
            }])
            ->orderBy('reservation_items_count', 'desc')
            ->limit(15)
            ->get();

        // User activity
        $userActivity = User::withCount(['reservations' => function ($q) use ($year, $month) {
            if ($month) {
                $q->whereYear('created_at', $year)->whereMonth('created_at', $month);
            } else {
                $q->whereYear('created_at', $year);
            }
        }])
        ->orderBy('reservations_count', 'desc')
        ->limit(10)
        ->get();

        return view('reservation-management.reports', compact(
            'monthlyTrends', 'statusDistribution', 'equipmentPopularity', 'userActivity', 'year', 'month'
        ));
    }

    public function generatePDF(Request $request)
    {
        try {
            // Get filters from request
            $filters = $request->only(['status', 'user', 'equipment', 'category', 'date_from', 'date_to', 'borrow_date_from', 'borrow_date_to']);
            
            // Build query with filters
            $query = Reservation::with(['user', 'items.equipment.category']);
            
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            
            if ($request->filled('user')) {
                $query->where(function($q) use ($request) {
                    $q->whereHas('user', function($userQuery) use ($request) {
                        $userQuery->where('name', 'like', '%' . $request->user . '%')
                                  ->orWhere('email', 'like', '%' . $request->user . '%');
                    })->orWhere('name', 'like', '%' . $request->user . '%')
                      ->orWhere('email', 'like', '%' . $request->user . '%');
                });
            }
            
            if ($request->filled('equipment')) {
                $query->whereHas('items.equipment', function($equipmentQuery) use ($request) {
                    $equipmentQuery->where('name', 'like', '%' . $request->equipment . '%');
                });
            }
            
            if ($request->filled('category')) {
                $query->whereHas('items.equipment.category', function($categoryQuery) use ($request) {
                    $categoryQuery->where('id', $request->category);
                });
            }
            
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }
            if ($request->filled('borrow_date_from')) {
                $query->whereDate('borrow_date', '>=', $request->borrow_date_from);
            }
            if ($request->filled('borrow_date_to')) {
                $query->whereDate('borrow_date', '<=', $request->borrow_date_to);
            }
            
            $reservations = $query->latest()->get();
            
            // Generate PDF
            $pdf = \App\Services\PDFService::generateReservationReport($reservations, $filters);
            
            $filename = 'reservation_report_' . now()->format('Y-m-d_H-i-s') . '.pdf';
            
            return $pdf->download($filename);
        } catch (\Exception $e) {
            \Log::error('PDF Generation Error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to generate PDF: ' . $e->getMessage()]);
        }
    }

    public function exportReservations(Request $request)
    {
        $reservations = Reservation::with(['user', 'items.equipment'])
            ->when($request->filled('status'), function($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->filled('date_from'), function($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->date_to);
            })
            ->get();

        $filename = 'reservations-export-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($reservations) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['ID', 'Code', 'User', 'Email', 'Status', 'Borrow Date', 'Return Date', 'Reason', 'Equipment', 'Quantity', 'Created At']);
            
            foreach ($reservations as $reservation) {
                foreach ($reservation->items as $item) {
                    fputcsv($file, [
                        $reservation->id,
                        $reservation->reservation_code,
                        $reservation->user ? $reservation->user->name : $reservation->name,
                        $reservation->user ? $reservation->user->email : $reservation->email,
                        $reservation->status,
                        $reservation->borrow_date,
                        $reservation->return_date,
                        $reservation->reason,
                        $item->equipment->name,
                        $item->quantity_requested,
                        $reservation->created_at
                    ]);
                }
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function pendingApprovals()
    {
        $pendingReservations = Reservation::with(['user', 'items.equipment.category'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

        return view('reservation-management.pending-approvals', compact('pendingReservations'));
    }

    public function overdueReservations()
    {
        $overdueReservations = Reservation::with(['user', 'items.equipment.category'])
            ->where('status', 'approved')
            ->where('return_date', '<', now())
            ->latest()
            ->paginate(15);

        return view('reservation-management.overdue', compact('overdueReservations'));
    }

    public function testEmailNotification(Reservation $reservation)
    {
        // This method is for testing email notifications
        // It should only be available in development/testing environments
        if (!app()->environment(['local', 'testing'])) {
            abort(404);
        }

        try {
            \Log::info("Testing email notification for reservation {$reservation->reservation_code}");
            
            // Test the notification service
            NotificationService::createReservationStatusNotification(
                $reservation, 
                'approved', 
                'This is a test notification to verify the email system is working.'
            );

            return response()->json([
                'success' => true,
                'message' => 'Test email notification sent successfully',
                'reservation_code' => $reservation->reservation_code,
                'email_sent_to' => $reservation->user ? $reservation->user->email : $reservation->email
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to send test email notification: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to send test email notification: ' . $e->getMessage()
            ], 500);
        }
    }
}
