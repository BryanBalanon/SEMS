<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\User;
use App\Models\MaintenanceRecord;
use App\Models\EquipmentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PDF;

class ReportGenerationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('can:manager');
    }

    public function index()
    {
        return view('reports.index');
    }

    public function equipmentUtilization(Request $request)
    {
        $query = Equipment::with('category');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('date_from')) {
            $query->whereHas('reservationItems.reservation', function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->date_from);
            });
        }

        if ($request->filled('date_to')) {
            $query->whereHas('reservationItems.reservation', function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->date_to);
            });
        }

        $equipment = $query->get()->map(function ($item) use ($request) {
            $dateFrom = $request->filled('date_from') ? $request->date_from : now()->startOfMonth();
            $dateTo = $request->filled('date_to') ? $request->date_to : now()->endOfMonth();

            $reservations = $item->reservationItems()
                ->whereHas('reservation', function ($q) use ($dateFrom, $dateTo) {
                    $q->whereBetween('created_at', [$dateFrom, $dateTo]);
                })
                ->get();

            $totalDays = Carbon::parse($dateFrom)->diffInDays(Carbon::parse($dateTo)) + 1;
            $utilizedDays = $reservations->sum('quantity_requested') * $totalDays;
            $utilizationRate = $item->quantity_total > 0 ? ($utilizedDays / ($item->quantity_total * $totalDays)) * 100 : 0;

            return [
                'id' => $item->id,
                'name' => $item->name,
                'category' => $item->category->name,
                'total_quantity' => $item->quantity_total,
                'available_quantity' => $item->quantity_available,
                'utilization_rate' => round($utilizationRate, 2),
                'reservation_count' => $reservations->count(),
                'total_requested' => $reservations->sum('quantity_requested'),
            ];
        })->sortByDesc('utilization_rate');

        $categories = EquipmentCategory::orderBy('name')->get();

        if ($request->filled('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('reports.equipment-utilization-pdf', compact('equipment', 'dateFrom', 'dateTo'));
            return $pdf->download('equipment-utilization-report.pdf');
        }

        return view('reports.equipment-utilization', compact('equipment', 'categories'));
    }

    public function reservationTrends(Request $request)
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

        // Equipment popularity
        $equipmentPopularity = Equipment::with('category')
            ->withCount(['reservationItems' => function ($q) use ($year, $month) {
                if ($month) {
                    $q->whereHas('reservation', function ($r) use ($year, $month) {
                        if ($month) {
                            $r->whereYear('created_at', $year)->whereMonth('created_at', $month);
                        } else {
                            $r->whereYear('created_at', $year);
                        }
                    });
                } else {
                    $q->whereHas('reservation', function ($r) use ($year) {
                        $r->whereYear('created_at', $year);
                    });
                }
            }])
            ->orderBy('reservation_items_count', 'desc')
            ->limit(10)
            ->get();

        if ($request->filled('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('reports.reservation-trends-pdf', compact(
                'monthlyTrends', 'statusDistribution', 'userActivity', 'equipmentPopularity', 'year', 'month'
            ));
            return $pdf->download('reservation-trends-report.pdf');
        }

        return view('reports.reservation-trends', compact(
            'monthlyTrends', 'statusDistribution', 'userActivity', 'equipmentPopularity', 'year', 'month'
        ));
    }

    public function maintenanceReport(Request $request)
    {
        $year = $request->filled('year') ? $request->year : date('Y');
        $month = $request->filled('month') ? $request->month : null;

        $query = MaintenanceRecord::query();

        if ($month) {
            $query->whereYear('performed_date', $year)->whereMonth('performed_date', $month);
        } else {
            $query->whereYear('performed_date', $year);
        }

        // Monthly maintenance costs
        $monthlyCosts = MaintenanceRecord::selectRaw('MONTH(performed_date) as month, SUM(cost) as total_cost, COUNT(*) as count')
            ->whereNotNull('cost')
            ->whereYear('performed_date', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Maintenance by type
        $maintenanceByType = $query->selectRaw('maintenance_type, COUNT(*) as count, SUM(cost) as total_cost')
            ->groupBy('maintenance_type')
            ->get();

        // Equipment maintenance frequency
        $equipmentMaintenance = Equipment::with('category')
            ->withCount(['maintenanceRecords' => function ($q) use ($year, $month) {
                if ($month) {
                    $q->whereYear('performed_date', $year)->whereMonth('performed_date', $month);
                } else {
                    $q->whereYear('performed_date', $year);
                }
            }])
            ->withSum(['maintenanceRecords' => function ($q) use ($year, $month) {
                if ($month) {
                    $q->whereYear('performed_date', $year)->whereMonth('performed_date', $month);
                } else {
                    $q->whereYear('performed_date', $year);
                }
            }], 'cost')
            ->orderBy('maintenance_records_count', 'desc')
            ->limit(15)
            ->get();

        // Overdue maintenance
        $overdueMaintenance = Equipment::where('next_maintenance_date', '<', now())
            ->with('category')
            ->orderBy('next_maintenance_date')
            ->get();

        if ($request->filled('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('reports.maintenance-report-pdf', compact(
                'monthlyCosts', 'maintenanceByType', 'equipmentMaintenance', 'overdueMaintenance', 'year', 'month'
            ));
            return $pdf->download('maintenance-report.pdf');
        }

        return view('reports.maintenance-report', compact(
            'monthlyCosts', 'maintenanceByType', 'equipmentMaintenance', 'overdueMaintenance', 'year', 'month'
        ));
    }

    public function userActivity(Request $request)
    {
        $year = $request->filled('year') ? $request->year : date('Y');
        $month = $request->filled('month') ? $request->month : null;

        $query = User::query();

        // User statistics
        $userStats = User::selectRaw('role, COUNT(*) as count')
            ->groupBy('role')
            ->get();

        // Most active users
        $activeUsers = User::withCount(['reservations' => function ($q) use ($year, $month) {
            if ($month) {
                $q->whereYear('created_at', $year)->whereMonth('created_at', $month);
            } else {
                $q->whereYear('created_at', $year);
            }
        }])
        ->withCount(['wishlists' => function ($q) use ($year, $month) {
            if ($month) {
                $q->whereYear('created_at', $year)->whereMonth('created_at', $month);
            } else {
                $q->whereYear('created_at', $year);
            }
        }])
        ->orderBy('reservations_count', 'desc')
        ->limit(20)
        ->get();

        // User registration trends
        $registrationTrends = User::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // User engagement by department (if available)
        $departmentStats = User::selectRaw('department, COUNT(*) as user_count')
            ->whereNotNull('department')
            ->groupBy('department')
            ->orderBy('user_count', 'desc')
            ->get();

        if ($request->filled('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('reports.user-activity-pdf', compact(
                'userStats', 'activeUsers', 'registrationTrends', 'departmentStats', 'year', 'month'
            ));
            return $pdf->download('user-activity-report.pdf');
        }

        return view('reports.user-activity', compact(
            'userStats', 'activeUsers', 'registrationTrends', 'departmentStats', 'year', 'month'
        ));
    }

    public function financialReport(Request $request)
    {
        $year = $request->filled('year') ? $request->year : date('Y');
        $month = $request->filled('month') ? $request->month : null;

        // Equipment purchase costs
        $equipmentCosts = Equipment::selectRaw('category_id, SUM(purchase_price) as total_cost, COUNT(*) as count')
            ->whereNotNull('purchase_price')
            ->with('category')
            ->groupBy('category_id')
            ->orderBy('total_cost', 'desc')
            ->get();

        // Maintenance costs
        $maintenanceCosts = MaintenanceRecord::selectRaw('MONTH(performed_date) as month, SUM(cost) as total_cost')
            ->whereNotNull('cost')
            ->whereYear('performed_date', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Total investment
        $totalInvestment = Equipment::whereNotNull('purchase_price')->sum('purchase_price');
        $totalMaintenanceCost = MaintenanceRecord::whereNotNull('cost')->sum('cost');
        $totalCost = $totalInvestment + $totalMaintenanceCost;

        // Cost by category
        $costByCategory = Equipment::selectRaw('category_id, SUM(purchase_price) as total_cost')
            ->whereNotNull('purchase_price')
            ->with('category')
            ->groupBy('category_id')
            ->orderBy('total_cost', 'desc')
            ->get();

        if ($request->filled('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('reports.financial-report-pdf', compact(
                'equipmentCosts', 'maintenanceCosts', 'totalInvestment', 'totalMaintenanceCost', 'totalCost', 'costByCategory', 'year', 'month'
            ));
            return $pdf->download('financial-report.pdf');
        }

        return view('reports.financial-report', compact(
            'equipmentCosts', 'maintenanceCosts', 'totalInvestment', 'totalMaintenanceCost', 'totalCost', 'costByCategory', 'year', 'month'
        ));
    }

    public function topWishlist(Request $request)
    {
        $year = $request->filled('year') ? $request->year : date('Y');
        $month = $request->filled('month') ? $request->month : null;

        $query = Equipment::with('category');

        // Top wishlisted equipment
        $topWishlisted = Equipment::with('category')
            ->where('wishlist_count', '>', 0)
            ->orderBy('wishlist_count', 'desc')
            ->get();

        // Wishlist trends by month (if we had wishlist records with timestamps)
        $wishlistTrends = Equipment::selectRaw('MONTH(created_at) as month, SUM(wishlist_count) as total_wishlists')
            ->where('wishlist_count', '>', 0)
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Wishlist by category
        $wishlistByCategory = Equipment::with('category')
            ->selectRaw('category_id, SUM(wishlist_count) as total_wishlists, COUNT(*) as equipment_count')
            ->where('wishlist_count', '>', 0)
            ->groupBy('category_id')
            ->orderBy('total_wishlists', 'desc')
            ->get();

        // Recently wishlisted (equipment with recent wishlist activity)
        $recentlyWishlisted = Equipment::with('category')
            ->where('wishlist_count', '>', 0)
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        if ($request->filled('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('reports.top-wishlist-pdf', compact(
                'topWishlisted', 'wishlistTrends', 'wishlistByCategory', 'recentlyWishlisted', 'year', 'month'
            ));
            return $pdf->download('top-wishlist-report.pdf');
        }

        return view('reports.top-wishlist', compact(
            'topWishlisted', 'wishlistTrends', 'wishlistByCategory', 'recentlyWishlisted', 'year', 'month'
        ));
    }

    public function mostBorrowed(Request $request)
    {
        $year = $request->filled('year') ? $request->year : date('Y');
        $month = $request->filled('month') ? $request->month : null;

        // Most borrowed equipment
        $mostBorrowed = Equipment::with('category')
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
            ->withSum(['reservationItems' => function ($q) use ($year, $month) {
                if ($month) {
                    $q->whereHas('reservation', function ($r) use ($year, $month) {
                        $r->whereYear('created_at', $year)->whereMonth('created_at', $month);
                    });
                } else {
                    $q->whereHas('reservation', function ($r) use ($year) {
                        $r->whereYear('created_at', $year);
                    });
                }
            }], 'quantity_requested')
            ->orderBy('reservation_items_count', 'desc')
            ->get();

        // Borrowing trends by month
        $monthlyBorrowing = Reservation::selectRaw('MONTH(created_at) as month, COUNT(*) as reservation_count')
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Borrowing by category
        $borrowingByCategory = Equipment::with('category')
            ->selectRaw('category_id, COUNT(DISTINCT equipment_id) as equipment_count, SUM(quantity_requested) as total_borrowed')
            ->join('reservation_items', 'equipment.id', '=', 'reservation_items.equipment_id')
            ->join('reservations', 'reservation_items.reservation_id', '=', 'reservations.id')
            ->when($month, function($q) use ($year, $month) {
                $q->whereYear('reservations.created_at', $year)->whereMonth('reservations.created_at', $month);
            }, function($q) use ($year) {
                $q->whereYear('reservations.created_at', $year);
            })
            ->groupBy('category_id')
            ->orderBy('total_borrowed', 'desc')
            ->get();

        if ($request->filled('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('reports.most-borrowed-pdf', compact(
                'mostBorrowed', 'monthlyBorrowing', 'borrowingByCategory', 'year', 'month'
            ));
            return $pdf->download('most-borrowed-report.pdf');
        }

        return view('reports.most-borrowed', compact(
            'mostBorrowed', 'monthlyBorrowing', 'borrowingByCategory', 'year', 'month'
        ));
    }

    public function damagedMissing(Request $request)
    {
        // Damaged equipment
        $damagedEquipment = Equipment::with('category')
            ->where('condition', 'damaged')
            ->orWhere('condition', 'needs_repair')
            ->orderBy('updated_at', 'desc')
            ->get();

        // Missing equipment (condition = lost)
        $missingEquipment = Equipment::with('category')
            ->where('condition', 'lost')
            ->orderBy('updated_at', 'desc')
            ->get();

        // Equipment by condition
        $equipmentByCondition = Equipment::selectRaw('condition, COUNT(*) as count')
            ->groupBy('condition')
            ->orderBy('count', 'desc')
            ->get();

        // Recent condition changes
        $recentChanges = Equipment::with('category')
            ->whereIn('condition', ['damaged', 'needs_repair', 'lost'])
            ->orderBy('updated_at', 'desc')
            ->limit(20)
            ->get();

        if ($request->filled('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('reports.damaged-missing-pdf', compact(
                'damagedEquipment', 'missingEquipment', 'equipmentByCondition', 'recentChanges'
            ));
            return $pdf->download('damaged-missing-report.pdf');
        }

        return view('reports.damaged-missing', compact(
            'damagedEquipment', 'missingEquipment', 'equipmentByCondition', 'recentChanges'
        ));
    }

    public function overdueTracking(Request $request)
    {
        // Overdue reservations
        $overdueReservations = Reservation::with(['user', 'items.equipment.category'])
            ->where('return_date', '<', now())
            ->whereIn('status', ['approved', 'picked_up'])
            ->orderBy('return_date', 'asc')
            ->get();

        // Overdue by days
        $overdueByDays = Reservation::selectRaw('
                CASE 
                    WHEN DATEDIFF(NOW(), return_date) <= 7 THEN "1-7 days"
                    WHEN DATEDIFF(NOW(), return_date) <= 14 THEN "8-14 days"
                    WHEN DATEDIFF(NOW(), return_date) <= 30 THEN "15-30 days"
                    ELSE "30+ days"
                END as overdue_range,
                COUNT(*) as count
            ')
            ->where('return_date', '<', now())
            ->whereIn('status', ['approved', 'picked_up'])
            ->groupBy('overdue_range')
            ->orderBy('count', 'desc')
            ->get();

        // Overdue equipment
        $overdueEquipment = Equipment::with('category')
            ->whereHas('reservationItems.reservation', function ($q) {
                $q->where('return_date', '<', now())
                  ->whereIn('status', ['approved', 'picked_up']);
            })
            ->withCount(['reservationItems' => function ($q) {
                $q->whereHas('reservation', function ($r) {
                    $r->where('return_date', '<', now())
                      ->whereIn('status', ['approved', 'picked_up']);
                });
            }])
            ->orderBy('reservation_items_count', 'desc')
            ->get();

        // Users with overdue items
        $usersWithOverdue = User::withCount(['reservations' => function ($q) {
            $q->where('return_date', '<', now())
              ->whereIn('status', ['approved', 'picked_up']);
        }])
        ->whereHas('reservations', function ($q) {
            $q->where('return_date', '<', now())
              ->whereIn('status', ['approved', 'picked_up']);
        })
        ->orderBy('reservations_count', 'desc')
        ->limit(10)
        ->get();

        if ($request->filled('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('reports.overdue-tracking-pdf', compact(
                'overdueReservations', 'overdueByDays', 'overdueEquipment', 'usersWithOverdue'
            ));
            return $pdf->download('overdue-tracking-report.pdf');
        }

        return view('reports.overdue-tracking', compact(
            'overdueReservations', 'overdueByDays', 'overdueEquipment', 'usersWithOverdue'
        ));
    }

    public function exportData(Request $request)
    {
        $type = $request->type;
        $format = $request->format ?? 'csv';

        switch ($type) {
            case 'equipment':
                $data = Equipment::with('category')->get();
                break;
            case 'reservations':
                $data = Reservation::with(['user', 'items.equipment'])->get();
                break;
            case 'users':
                $data = User::withCount(['reservations', 'wishlists'])->get();
                break;
            case 'maintenance':
                $data = MaintenanceRecord::with(['equipment.category'])->get();
                break;
            default:
                return back()->withErrors(['error' => 'Invalid export type']);
        }

        if ($format === 'pdf') {
            $pdf = PDF::loadView('reports.export-pdf', compact('data', 'type'));
            return $pdf->download($type . '-export.pdf');
        } else {
            // CSV export
            $filename = $type . '-export-' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($data, $type) {
                $file = fopen('php://output', 'w');
                
                // Add headers based on type
                switch ($type) {
                    case 'equipment':
                        fputcsv($file, ['ID', 'Name', 'Model', 'Category', 'Total Quantity', 'Available Quantity', 'Location', 'Purchase Date', 'Purchase Price']);
                        foreach ($data as $item) {
                            fputcsv($file, [
                                $item->id,
                                $item->name,
                                $item->model,
                                $item->category->name ?? '',
                                $item->quantity_total,
                                $item->quantity_available,
                                $item->location,
                                $item->purchase_date,
                                $item->purchase_price
                            ]);
                        }
                        break;
                    case 'reservations':
                        fputcsv($file, ['ID', 'Code', 'User', 'Status', 'Borrow Date', 'Return Date', 'Created At']);
                        foreach ($data as $item) {
                            fputcsv($file, [
                                $item->id,
                                $item->reservation_code,
                                $item->user->name ?? $item->name,
                                $item->status,
                                $item->borrow_date,
                                $item->return_date,
                                $item->created_at
                            ]);
                        }
                        break;
                }
                
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }
    }
}
