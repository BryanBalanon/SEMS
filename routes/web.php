<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EquipmentCategoryController;
use App\Http\Controllers\EquipmentManagementController;
use App\Http\Controllers\MaintenanceManagementController;
use App\Http\Controllers\ReportGenerationController;
use App\Http\Controllers\ProfileUserManagementController;
use App\Http\Controllers\ReservationManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Guest-accessible equipment routes (no login required)
Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');
Route::get('/equipment/{equipment}', [EquipmentController::class, 'show'])->name('equipment.show');

// Guest reservation submission (no login required)
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');

// Guest reservation tracking (no login required)
Route::get('/reservations/track', [ReservationController::class, 'track'])->name('reservations.track');
Route::get('/reservations/{reservationId}/guest-confirmation', [ReservationController::class, 'guestConfirmation'])->name('reservations.guest-confirmation');
Route::get('/reservations/{reservation}/confirmation', [ReservationController::class, 'confirmation'])->name('reservations.confirmation');

// Wishlist routes (no login required) - tracks popularity, not user-specific
Route::post('/wishlist/add/{equipment}', [WishlistController::class, 'add'])->name('wishlist.add');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Reservation routes (require login)
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
    
    // Notification routes (require login)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    
    // Equipment routes (require login; policy checks enforce roles)
    Route::get('/equipment/create', [EquipmentController::class, 'create'])->name('equipment.create');
    Route::post('/equipment', [EquipmentController::class, 'store'])->name('equipment.store');
    Route::get('/equipment/{equipment}/edit', [EquipmentController::class, 'edit'])->name('equipment.edit');
    Route::put('/equipment/{equipment}', [EquipmentController::class, 'update'])->name('equipment.update');
    Route::delete('/equipment/{equipment}', [EquipmentController::class, 'destroy'])->name('equipment.destroy');
    
    // Reservation management routes (require login)
    Route::get('/reservations/{reservation}/edit', [ReservationController::class, 'edit'])->name('reservations.edit');
    Route::put('/reservations/{reservation}', [ReservationController::class, 'update'])->name('reservations.update');
    

    
    // Manager/Admin routes (require manager role)
    Route::middleware(['can:manager'])->group(function () {
        // Equipment Category Management
        Route::get('/equipment-categories', [EquipmentCategoryController::class, 'index'])->name('equipment-categories.index');
        Route::get('/equipment-categories/create', [EquipmentCategoryController::class, 'create'])->name('equipment-categories.create');
        Route::post('/equipment-categories', [EquipmentCategoryController::class, 'store'])->name('equipment-categories.store');
        Route::get('/equipment-categories/{category}', [EquipmentCategoryController::class, 'show'])->name('equipment-categories.show');
        Route::get('/equipment-categories/{category}/edit', [EquipmentCategoryController::class, 'edit'])->name('equipment-categories.edit');
        Route::put('/equipment-categories/{category}', [EquipmentCategoryController::class, 'update'])->name('equipment-categories.update');
        Route::delete('/equipment-categories/{category}', [EquipmentCategoryController::class, 'destroy'])->name('equipment-categories.destroy');
        
                    // Equipment Management
            Route::get('/equipment-management', [EquipmentManagementController::class, 'index'])->name('equipment-management.index');
            Route::get('/equipment-management/create', [EquipmentManagementController::class, 'create'])->name('equipment-management.create');
            Route::post('/equipment-management', [EquipmentManagementController::class, 'store'])->name('equipment-management.store');
            Route::get('/equipment-management/{equipment}', [EquipmentManagementController::class, 'show'])->name('equipment-management.show');
            Route::get('/equipment-management/{equipment}/edit', [EquipmentManagementController::class, 'edit'])->name('equipment-management.edit');
            Route::put('/equipment-management/{equipment}', [EquipmentManagementController::class, 'update'])->name('equipment-management.update');
            Route::delete('/equipment-management/{equipment}', [EquipmentManagementController::class, 'destroy'])->name('equipment-management.destroy');
            Route::get('/equipment-management/{equipment}/maintenance', [EquipmentManagementController::class, 'maintenance'])->name('equipment-management.maintenance');
            Route::post('/equipment-management/{equipment}/maintenance', [EquipmentManagementController::class, 'addMaintenanceRecord'])->name('equipment-management.maintenance.store');
            Route::delete('/equipment-management/{equipment}/images/{image}', [EquipmentManagementController::class, 'deleteImage'])->name('equipment-management.images.destroy');
        
        // Maintenance Management
        Route::get('/maintenance-management', [MaintenanceManagementController::class, 'index'])->name('maintenance-management.index');
        Route::get('/maintenance-management/{equipment}', [MaintenanceManagementController::class, 'show'])->name('maintenance-management.show');
        Route::get('/maintenance-management/{equipment}/create-record', [MaintenanceManagementController::class, 'createRecord'])->name('maintenance-management.create-record');
        Route::post('/maintenance-management/{equipment}/store-record', [MaintenanceManagementController::class, 'storeRecord'])->name('maintenance-management.store-record');
        Route::get('/maintenance-management/records/{maintenanceRecord}/edit', [MaintenanceManagementController::class, 'editRecord'])->name('maintenance-management.edit-record');
        Route::put('/maintenance-management/records/{maintenanceRecord}', [MaintenanceManagementController::class, 'updateRecord'])->name('maintenance-management.update-record');
        Route::delete('/maintenance-management/records/{maintenanceRecord}', [MaintenanceManagementController::class, 'deleteRecord'])->name('maintenance-management.delete-record');
        Route::get('/maintenance-management/schedule', [MaintenanceManagementController::class, 'schedule'])->name('maintenance-management.schedule');
        Route::get('/maintenance-management/reports', [MaintenanceManagementController::class, 'reports'])->name('maintenance-management.reports');
        Route::post('/maintenance-management/bulk-update', [MaintenanceManagementController::class, 'bulkUpdate'])->name('maintenance-management.bulk-update');
        
        // Report Generation
        Route::get('/reports', [ReportGenerationController::class, 'index'])->name('reports.index');
        Route::get('/reports/reservation-trends', [ReportGenerationController::class, 'reservationTrends'])->name('reports.reservation-trends');
        Route::get('/reports/maintenance', [ReportGenerationController::class, 'maintenanceReport'])->name('reports.maintenance');
        Route::get('/reports/top-wishlist', [ReportGenerationController::class, 'topWishlist'])->name('reports.top-wishlist');
        Route::get('/reports/most-borrowed', [ReportGenerationController::class, 'mostBorrowed'])->name('reports.most-borrowed');
        Route::get('/reports/damaged-missing', [ReportGenerationController::class, 'damagedMissing'])->name('reports.damaged-missing');
        Route::get('/reports/overdue-tracking', [ReportGenerationController::class, 'overdueTracking'])->name('reports.overdue-tracking');
        
        // Reservation Management
        Route::get('/reservation-management', [ReservationManagementController::class, 'index'])->name('reservation-management.index');
        Route::get('/reservation-management/{reservation}', [ReservationManagementController::class, 'show'])->name('reservation-management.show');
        Route::get('/reservation-management/{reservation}/edit', [ReservationManagementController::class, 'edit'])->name('reservation-management.edit');
        Route::put('/reservation-management/{reservation}', [ReservationManagementController::class, 'update'])->name('reservation-management.update');
        Route::delete('/reservation-management/{reservation}', [ReservationManagementController::class, 'destroy'])->name('reservation-management.destroy');
        Route::post('/reservation-management/bulk-update', [ReservationManagementController::class, 'bulkUpdate'])->name('reservation-management.bulk-update');
        Route::get('/reservation-management/calendar', [ReservationManagementController::class, 'calendar'])->name('reservation-management.calendar');
        Route::get('/reservation-management/reports', [ReservationManagementController::class, 'reports'])->name('reservation-management.reports');
        Route::get('/reservation-management/export', [ReservationManagementController::class, 'exportReservations'])->name('reservation-management.export');
        Route::get('/reservation-management/pending', [ReservationManagementController::class, 'pendingApprovals'])->name('reservation-management.pending');
        Route::get('/reservation-management/overdue', [ReservationManagementController::class, 'overdueReservations'])->name('reservation-management.overdue');
        
        // Test route for email notifications (development/testing only)
        if (app()->environment(['local', 'testing'])) {
            Route::get('/reservation-management/{reservation}/test-email', [ReservationManagementController::class, 'testEmailNotification'])->name('reservation-management.test-email');
        }
    });
    
    // Admin-only routes
    Route::middleware(['can:admin'])->group(function () {
        Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/reservations', [AdminController::class, 'reservations'])->name('admin.reservations');
        Route::get('/admin/reservations/{reservation}', [AdminController::class, 'showReservation'])->name('admin.reservations.show');
        Route::put('/admin/reservations/{reservation}', [AdminController::class, 'updateReservation'])->name('admin.reservations.update');
        Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
        Route::put('/admin/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.role');
        Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
        Route::get('/admin/maintenance', [AdminController::class, 'maintenance'])->name('admin.maintenance');
        Route::get('/admin/settings', [AdminController::class, 'systemSettings'])->name('admin.settings');
        
        // Profile User Management (Admin only)
        Route::get('/profile-user-management', [ProfileUserManagementController::class, 'index'])->name('profile-user-management.index');
        Route::get('/profile-user-management/create', [ProfileUserManagementController::class, 'create'])->name('profile-user-management.create');
        Route::post('/profile-user-management', [ProfileUserManagementController::class, 'store'])->name('profile-user-management.store');
        Route::get('/profile-user-management/{user}', [ProfileUserManagementController::class, 'show'])->name('profile-user-management.show');
        Route::get('/profile-user-management/{user}/edit', [ProfileUserManagementController::class, 'edit'])->name('profile-user-management.edit');
        Route::put('/profile-user-management/{user}', [ProfileUserManagementController::class, 'update'])->name('profile-user-management.update');
        Route::put('/profile-user-management/{user}/password', [ProfileUserManagementController::class, 'updatePassword'])->name('profile-user-management.password');
        Route::put('/profile-user-management/{user}/role', [ProfileUserManagementController::class, 'updateRole'])->name('profile-user-management.role');
        Route::patch('/profile-user-management/{user}/toggle-status', [ProfileUserManagementController::class, 'toggleStatus'])->name('profile-user-management.toggle-status');
        Route::patch('/profile-user-management/{user}/verify-email', [ProfileUserManagementController::class, 'verifyEmail'])->name('profile-user-management.verify-email');
        Route::delete('/profile-user-management/{user}', [ProfileUserManagementController::class, 'destroy'])->name('profile-user-management.destroy');
        Route::post('/profile-user-management/bulk-actions', [ProfileUserManagementController::class, 'bulkActions'])->name('profile-user-management.bulk-actions');
        Route::get('/profile-user-management/export', [ProfileUserManagementController::class, 'exportUsers'])->name('profile-user-management.export');
        Route::get('/profile-user-management/{user}/activity', [ProfileUserManagementController::class, 'userActivity'])->name('profile-user-management.activity');
    });
});

require __DIR__.'/auth.php';
