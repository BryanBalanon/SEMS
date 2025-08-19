<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\User;
use App\Models\MaintenanceRecord;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $user = auth()->user();
            
            if ($user->isAdmin()) {
                return $this->adminDashboard();
            } elseif ($user->isManager()) {
                return $this->managerDashboard();
            } else {
                return $this->userDashboard();
            }
        } catch (\Exception $e) {
            \Log::error('Dashboard error: ' . $e->getMessage());
            return back()->with('error', 'Unable to load dashboard. Please try again.');
        }
    }

    private function adminDashboard()
    {
        // Equipment statistics - now based on instances
        $totalEquipment = Equipment::count();
        $totalInstances = \App\Models\EquipmentInstance::count();
        $availableInstances = \App\Models\EquipmentInstance::where('is_available', true)->where('is_active', true)->count();
        $unavailableInstances = \App\Models\EquipmentInstance::where('is_available', false)->where('is_active', true)->count();
        $damagedInstances = \App\Models\EquipmentInstance::where('condition', 'damaged')->where('is_active', true)->count();
        $lostInstances = \App\Models\EquipmentInstance::where('condition', 'lost')->where('is_active', true)->count();
        $instancesNeedingMaintenance = \App\Models\EquipmentInstance::where('condition', 'needs_repair')->where('is_active', true)->count();

        // Reservation statistics
        $totalReservations = Reservation::count();
        $pendingReservations = Reservation::where('status', 'pending')->count();
        $approvedReservations = Reservation::where('status', 'approved')->count();
        $overdueReservations = Reservation::where('status', 'picked_up')
            ->where('return_date', '<', now())
            ->count();
        $completedReservations = Reservation::where('status', 'returned')->count();

        // User statistics
        $totalUsers = User::count();
        $activeUsers = User::where('created_at', '>=', now()->subDays(30))->count();

        // Equipment by category with instance counts
        $equipmentByCategory = DB::table('equipment')
            ->join('equipment_categories', 'equipment.category_id', '=', 'equipment_categories.id')
            ->leftJoin('equipment_instances', 'equipment.id', '=', 'equipment_instances.equipment_id')
            ->select(
                'equipment_categories.name',
                DB::raw('COUNT(DISTINCT equipment.id) as equipment_count'),
                DB::raw('COUNT(equipment_instances.id) as instance_count')
            )
            ->groupBy('equipment_categories.id', 'equipment_categories.name')
            ->get();

        // Monthly reservation trends for the last 6 months (continuous months)
        $driver = DB::getDriverName();
        $monthExpression = match ($driver) {
            'sqlite' => "strftime('%Y-%m', created_at)",
            'pgsql' => "to_char(created_at, 'YYYY-MM')",
            default => "DATE_FORMAT(created_at, '%Y-%m')", // MySQL / MariaDB
        };

        $monthlyReservationsRaw = DB::table('reservations')
            ->select(DB::raw("$monthExpression as month"), DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Ensure all last 6 months are present with zeroes if missing
        $monthlyReservationsMap = $monthlyReservationsRaw->pluck('count', 'month');
        $monthlyReservations = collect();
        $startMonth = now()->copy()->startOfMonth()->subMonths(5);
        for ($i = 0; $i < 6; $i++) {
            $monthKey = $startMonth->copy()->addMonths($i)->format('Y-m');
            $monthlyReservations->push([
                'month' => $monthKey,
                'count' => (int) ($monthlyReservationsMap[$monthKey] ?? 0),
            ]);
        }
        // Convert to collection of objects for view compatibility
        $monthlyReservations = $monthlyReservations->map(function ($row) {
            return (object) $row;
        });

        // Equipment status distribution for pie chart
        $equipmentStatusData = [
            'Available' => $availableInstances,
            'Unavailable' => $unavailableInstances,
            'Damaged' => $damagedInstances,
            'Needs Repair' => $instancesNeedingMaintenance,
            'Lost' => $lostInstances
        ];

        // Top borrowed equipment (by instances)
        $topBorrowed = DB::table('reservation_item_instances')
            ->join('equipment_instances', 'reservation_item_instances.equipment_instance_id', '=', 'equipment_instances.id')
            ->join('equipment', 'equipment_instances.equipment_id', '=', 'equipment.id')
            ->select('equipment.name', DB::raw('COUNT(*) as total_borrowed'))
            ->groupBy('equipment.id', 'equipment.name')
            ->orderBy('total_borrowed', 'desc')
            ->limit(8)
            ->get();

        // Recent reservations
        $recentReservations = Reservation::with('user', 'items.equipment')
            ->latest()
            ->limit(5)
            ->get();

        // Overdue tracking
        $overdueTracking = Reservation::where('status', 'picked_up')
            ->where('return_date', '<', now())
            ->with(['user', 'items.equipment'])
            ->orderBy('return_date', 'asc')
            ->limit(10)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalEquipment',
            'totalInstances',
            'availableInstances',
            'unavailableInstances',
            'damagedInstances',
            'lostInstances',
            'instancesNeedingMaintenance',
            'totalReservations',
            'pendingReservations',
            'approvedReservations',
            'overdueReservations',
            'completedReservations',
            'totalUsers',
            'activeUsers',
            'equipmentByCategory',
            'monthlyReservations',
            'equipmentStatusData',
            'topBorrowed',
            'recentReservations',
            'overdueTracking'
        ));
    }

    private function managerDashboard()
    {
        // Equipment statistics for managers - now based on instances
        $totalEquipment = Equipment::count();
        $totalInstances = \App\Models\EquipmentInstance::count();
        $availableInstances = \App\Models\EquipmentInstance::where('is_available', true)->where('is_active', true)->count();
        $instancesNeedingMaintenance = \App\Models\EquipmentInstance::where('condition', 'needs_repair')->where('is_active', true)->count();
        $damagedInstances = \App\Models\EquipmentInstance::where('condition', 'damaged')->where('is_active', true)->count();

        // Reservation statistics
        $pendingReservations = Reservation::where('status', 'pending')->count();
        $approvedReservations = Reservation::where('status', 'approved')->count();
        $overdueReservations = Reservation::where('status', 'picked_up')
            ->where('return_date', '<', now())
            ->count();

        // Recent reservations
        $recentReservations = Reservation::with('user', 'items.equipment')
            ->latest()
            ->limit(5)
            ->get();

        // Equipment needing maintenance
        $maintenanceNeeded = \App\Models\EquipmentInstance::where('condition', 'needs_repair')
            ->where('is_active', true)
            ->with('equipment.category')
            ->get();

        return view('manager.dashboard.index', compact(
            'totalEquipment',
            'totalInstances',
            'availableInstances',
            'instancesNeedingMaintenance',
            'damagedInstances',
            'pendingReservations',
            'approvedReservations',
            'overdueReservations',
            'recentReservations',
            'maintenanceNeeded'
        ));
    }

    private function userDashboard()
    {
        $user = auth()->user();
        
        // User's reservations
        $userReservations = $user->reservations()
            ->with('items.equipment')
            ->latest()
            ->limit(5)
            ->get();

        // Active reservations count
        $activeReservations = $user->reservations()
            ->whereIn('status', ['pending', 'approved', 'picked_up'])
            ->count();

        // Completed reservations count
        $completedReservations = $user->reservations()
            ->where('status', 'returned')
            ->count();

        // Recent equipment
        $recentEquipment = Equipment::where('is_active', true)
            ->where('quantity_available', '>', 0)
            ->with('category')
            ->latest()
            ->limit(6)
            ->get();

        return view('user.dashboard.index', compact(
            'userReservations',
            'activeReservations',
            'completedReservations',
            'recentEquipment'
        ));
    }
}
