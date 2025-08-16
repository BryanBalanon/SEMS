<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Reservation;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Rules\UbaguioEmail;

class ProfileUserManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('can:admin');
    }

    public function index(Request $request)
    {
        $query = User::withCount(['reservations', 'wishlists']);

        // Apply filters
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('department', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            switch ($request->status) {
                case 'active':
                    $query->where('is_active', true);
                    break;
                case 'inactive':
                    $query->where('is_active', false);
                    break;
                case 'verified':
                    $query->whereNotNull('email_verified_at');
                    break;
                case 'unverified':
                    $query->whereNull('email_verified_at');
                    break;
            }
        }

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        $users = $query->latest()->paginate(15);
        $departments = User::whereNotNull('department')->distinct()->pluck('department');
        $roles = ['user', 'manager', 'admin'];

        return view('admin.user-management.index', compact('users', 'departments', 'roles'));
    }

    public function show(User $user)
    {
        $user->load(['reservations.items.equipment', 'wishlists.equipment']);
        
        $recentReservations = $user->reservations()->with('items.equipment')->latest()->limit(10)->get();
        $recentWishlists = $user->wishlists()->with('equipment')->latest()->limit(10)->get();
        
        $stats = [
            'total_reservations' => $user->reservations()->count(),
            'pending_reservations' => $user->reservations()->where('status', 'pending')->count(),
            'approved_reservations' => $user->reservations()->where('status', 'approved')->count(),
            'total_wishlists' => $user->wishlists()->count(),
            'last_activity' => $user->reservations()->latest()->first()?->created_at ?? $user->created_at,
        ];

        return view('admin.user-management.show', compact('user', 'recentReservations', 'recentWishlists', 'stats'));
    }

    public function create()
    {
        $roles = ['manager', 'admin'];
        $departments = User::whereNotNull('department')->distinct()->pluck('department');
        
        return view('admin.user-management.create', compact('roles', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', 'unique:users', new UbaguioEmail],
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(['manager', 'admin'])],
            'department' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'is_active' => 'boolean',
            'email_verified_at' => 'nullable|date',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->has('is_active');
        
        if ($request->filled('email_verified_at')) {
            $validated['email_verified_at'] = now();
        }

        User::create($validated);

        return redirect()->route('profile-user-management.index')
            ->with('success', 'User created successfully');
    }

    public function edit(User $user)
    {
        $roles = ['manager', 'admin'];
        $departments = User::whereNotNull('department')->distinct()->pluck('department');
        
        return view('admin.user-management.edit', compact('user', 'roles', 'departments'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id), new UbaguioEmail],
            'role' => ['required', Rule::in(['manager', 'admin'])],
            'department' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'is_active' => 'boolean',
            'email_verified_at' => 'nullable|date',
        ]);

        $validated['is_active'] = $request->has('is_active');
        
        if ($request->filled('email_verified_at')) {
            $validated['email_verified_at'] = now();
        } elseif ($request->has('email_verified_at') && !$request->filled('email_verified_at')) {
            $validated['email_verified_at'] = null;
        }

        $user->update($validated);

        return redirect()->route('profile-user-management.show', $user)
            ->with('success', 'User updated successfully');
    }

    public function updatePassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('profile-user-management.show', $user)
            ->with('success', 'User password updated successfully');
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['manager', 'admin'])],
        ]);

        // Prevent admin from changing their own role
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot change your own role']);
        }

        $user->update($validated);

        return redirect()->route('profile-user-management.show', $user)
            ->with('success', 'User role updated successfully');
    }

    public function toggleStatus(User $user)
    {
        // Prevent admin from deactivating themselves
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot deactivate your own account']);
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activated' : 'deactivated';
        return redirect()->route('profile-user-management.show', $user)
            ->with('success', "User account {$status} successfully");
    }

    public function verifyEmail(User $user)
    {
        $user->update(['email_verified_at' => now()]);

        return redirect()->route('profile-user-management.show', $user)
            ->with('success', 'User email verified successfully');
    }

    public function destroy(User $user)
    {
        // Prevent admin from deleting themselves
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot delete your own account']);
        }

        // Check if user has active reservations
        if ($user->reservations()->whereIn('status', ['pending', 'approved', 'picked_up'])->exists()) {
            return back()->withErrors(['error' => 'Cannot delete user with active reservations']);
        }

        // Delete user's profile picture if exists
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        $user->delete();

        return redirect()->route('profile-user-management.index')
            ->with('success', 'User deleted successfully');
    }

    public function bulkActions(Request $request)
    {
        $validated = $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'action' => 'required|in:activate,deactivate,delete,change_role,verify_email',
            'role' => 'required_if:action,change_role|in:user,manager,admin',
        ]);

        $userIds = $validated['user_ids'];
        $action = $validated['action'];

        // Prevent admin from affecting themselves
        $userIds = array_filter($userIds, function($id) {
            return $id != auth()->id();
        });

        switch ($action) {
            case 'activate':
                User::whereIn('id', $userIds)->update(['is_active' => true]);
                $message = 'Users activated successfully';
                break;
                
            case 'deactivate':
                User::whereIn('id', $userIds)->update(['is_active' => false]);
                $message = 'Users deactivated successfully';
                break;
                
            case 'change_role':
                User::whereIn('id', $userIds)->update(['role' => $validated['role']]);
                $message = 'User roles updated successfully';
                break;
                
            case 'verify_email':
                User::whereIn('id', $userIds)->update(['email_verified_at' => now()]);
                $message = 'User emails verified successfully';
                break;
                
            case 'delete':
                // Check for active reservations
                $usersWithReservations = User::whereIn('id', $userIds)
                    ->whereHas('reservations', function($q) {
                        $q->whereIn('status', ['pending', 'approved', 'picked_up']);
                    })
                    ->pluck('name');
                
                if ($usersWithReservations->count() > 0) {
                    return back()->withErrors(['error' => 'Cannot delete users with active reservations: ' . $usersWithReservations->implode(', ')]);
                }
                
                User::whereIn('id', $userIds)->delete();
                $message = 'Users deleted successfully';
                break;
        }

        return redirect()->route('profile-user-management.index')
            ->with('success', $message);
    }

    public function exportUsers(Request $request)
    {
        $users = User::withCount(['reservations', 'wishlists'])
            ->when($request->filled('role'), function($q) use ($request) {
                $q->where('role', $request->role);
            })
            ->when($request->filled('department'), function($q) use ($request) {
                $q->where('department', $request->department);
            })
            ->get();

        $filename = 'users-export-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['ID', 'Name', 'Email', 'Role', 'Department', 'Contact Number', 'Address', 'Reservations Count', 'Wishlists Count', 'Status', 'Email Verified', 'Created At']);
            
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->role,
                    $user->department,
                    $user->contact_number,
                    $user->address,
                    $user->reservations_count,
                    $user->wishlists_count,
                    $user->is_active ? 'Active' : 'Inactive',
                    $user->email_verified_at ? 'Yes' : 'No',
                    $user->created_at
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function userActivity(User $user)
    {
        $reservations = $user->reservations()->with('items.equipment')->latest()->paginate(15);
        $wishlists = $user->wishlists()->with('equipment')->latest()->paginate(15);
        
        $monthlyActivity = $user->reservations()
            ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        return view('admin.user-management.activity', compact('user', 'reservations', 'wishlists', 'monthlyActivity'));
    }
}
