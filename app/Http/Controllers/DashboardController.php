<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\MaintenanceRecord;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isManager()) {
            return $this->managerDashboard();
        }
        
        return $this->userDashboard();
    }

    private function adminDashboard()
    {
        $stats = [
            'total_equipment' => Equipment::count(),
            'available_equipment' => Equipment::where('quantity_available', '>', 0)->count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'overdue_maintenance' => Equipment::whereNotNull('next_maintenance_date')
                ->where('next_maintenance_date', '<', now())
                ->count(),
            'total_users' => User::count(),
            'active_reservations' => Reservation::whereIn('status', ['approved', 'picked_up'])->count(),
        ];

        $recent_reservations = Reservation::with('user', 'items.equipment')
            ->latest()
            ->limit(5)
            ->get();

        $overdue_maintenance = Equipment::whereNotNull('next_maintenance_date')
            ->where('next_maintenance_date', '<', now())
            ->with('category')
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact('stats', 'recent_reservations', 'overdue_maintenance'));
    }

    private function managerDashboard()
    {
        $stats = [
            'total_equipment' => Equipment::count(),
            'available_equipment' => Equipment::where('quantity_available', '>', 0)->count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'active_reservations' => Reservation::whereIn('status', ['approved', 'picked_up'])->count(),
            'overdue_maintenance' => Equipment::whereNotNull('next_maintenance_date')
                ->where('next_maintenance_date', '<', now())
                ->count(),
        ];

        $recent_reservations = Reservation::with('user', 'items.equipment')
            ->latest()
            ->limit(5)
            ->get();

        return view('manager.dashboard.index', compact('stats', 'recent_reservations'));
    }

    private function userDashboard()
    {
        $stats = [
            'my_reservations' => Auth::user()->reservations()->count(),
            'pending_reservations' => Auth::user()->reservations()->where('status', 'pending')->count(),
            'active_reservations' => Auth::user()->reservations()->whereIn('status', ['approved', 'picked_up'])->count(),
            'wishlist_count' => Auth::user()->wishlists()->count(),
        ];

        $recent_reservations = Auth::user()->reservations()
            ->with('items.equipment')
            ->latest()
            ->limit(5)
            ->get();

        return view('user.dashboard.index', compact('stats', 'recent_reservations'));
    }
}
