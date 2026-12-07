<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminRepairController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\DamageReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityCategoryController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\MaintenanceTaskController;
use App\Http\Controllers\RecurringDamageController;
use App\Http\Controllers\ReportExportController;
use App\Http\Controllers\SystemNotificationController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Classroom Facility Damage Reporting & Monitoring System
|--------------------------------------------------------------------------
*/

// Public & Authentication Routes
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard & Profile
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');


    // Notifications
    Route::get('/notifications', [SystemNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [SystemNotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [SystemNotificationController::class, 'markAllAsRead'])->name('notifications.read_all');

    // Damage Reporting
    Route::get('/reports', [DamageReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/create', [DamageReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [DamageReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{report}', [DamageReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{report}/edit', [DamageReportController::class, 'edit'])->name('reports.edit');
    Route::put('/reports/{report}', [DamageReportController::class, 'update'])->name('reports.update');
    Route::delete('/reports/{report}', [DamageReportController::class, 'destroy'])->name('reports.destroy');

    // Dynamic Lookups for Forms
    Route::get('/api/classrooms/{classroom}/facilities', [ClassroomController::class, 'getFacilities'])->name('api.classroom.facilities');

    // Maintenance Tasks (Personnel & Admins)
    Route::get('/maintenance/tasks', [MaintenanceTaskController::class, 'index'])->name('maintenance.tasks.index');
    Route::get('/maintenance/tasks/{task}', [MaintenanceTaskController::class, 'show'])->name('maintenance.tasks.show');
    Route::patch('/maintenance/tasks/{task}/status', [MaintenanceTaskController::class, 'updateStatus'])->name('maintenance.tasks.update_status');
    Route::get('/maintenance/tasks/{task}/complete', [MaintenanceTaskController::class, 'completeForm'])->name('maintenance.tasks.complete_form');
    Route::post('/maintenance/tasks/{task}/complete', [MaintenanceTaskController::class, 'completeSubmit'])->name('maintenance.tasks.complete_submit');

    // School Administrator & System Administrator Routes
    Route::middleware(['role:school_admin,system_admin'])->group(function () {
        // Report review & assignment
        Route::post('/reports/{report}/review', [DamageReportController::class, 'review'])->name('reports.review');
        Route::post('/reports/{report}/assign', [MaintenanceTaskController::class, 'assign'])->name('reports.assign');

        // Repair verification & expenses
        Route::get('/admin/repairs', [AdminRepairController::class, 'index'])->name('admin.repairs.index');
        Route::get('/admin/repairs/{task}', [AdminRepairController::class, 'show'])->name('admin.repairs.show');
        Route::post('/admin/repairs/{task}/verify', [AdminRepairController::class, 'verify'])->name('admin.repairs.verify');

        // Recurring damage monitoring & decision engine
        Route::get('/admin/recurring', [RecurringDamageController::class, 'index'])->name('admin.recurring.index');
        Route::get('/admin/recurring/facility/{facility}', [RecurringDamageController::class, 'facilityHistory'])->name('admin.recurring.facility_history');
        Route::get('/admin/recurring/classroom/{classroom}', [RecurringDamageController::class, 'classroomHistory'])->name('admin.recurring.classroom_history');

        // Filterable reports & export (CSV, Printable HTML)
        Route::get('/admin/reports-export', [ReportExportController::class, 'index'])->name('admin.reports.export');

        // Facility Management
        Route::resource('admin/buildings', BuildingController::class, ['as' => 'admin'])->except(['show']);
        Route::resource('admin/classrooms', ClassroomController::class, ['as' => 'admin'])->except(['show']);
        Route::resource('admin/categories', FacilityCategoryController::class, ['as' => 'admin'])->except(['show']);
        Route::resource('admin/facilities', FacilityController::class, ['as' => 'admin'])->except(['show']);
    });

    // System Administrator Only Routes
    Route::middleware(['role:system_admin'])->group(function () {
        Route::resource('admin/users', UserManagementController::class, ['as' => 'admin'])->except(['show']);
        Route::patch('/admin/users/{user}/toggle', [UserManagementController::class, 'toggleStatus'])->name('admin.users.toggle');
        Route::get('/admin/logs', [ActivityLogController::class, 'index'])->name('admin.logs.index');
        Route::get('/admin/settings', [SystemSettingController::class, 'index'])->name('admin.settings.index');
        Route::put('/admin/settings', [SystemSettingController::class, 'update'])->name('admin.settings.update');
    });
});
