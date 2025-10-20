<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\AttendeeController;
use App\Http\Controllers\AnalyticsController;

// Analytics routes
Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

// API routes for mobile app
Route::get('/api/events', [EventController::class, 'apiIndex'])->name('api.events.index');
Route::delete('/api/events/{id}', [EventController::class, 'apiDestroy'])->name('api.events.destroy');

// Analytics API routes
Route::get('/api/analytics', [AnalyticsController::class, 'getAnalytics'])->name('api.analytics');
Route::get('/api/analytics/detailed', [AnalyticsController::class, 'getDetailedAnalytics'])->name('api.analytics.detailed');

// Dashboard API routes for React frontend
Route::get('/api/dashboard/overview', [AnalyticsController::class, 'getDashboardOverview'])->name('api.dashboard.overview');
Route::get('/api/events/list', [AnalyticsController::class, 'getEventsList'])->name('api.events.list');
Route::post('/api/events/create', [AnalyticsController::class, 'createEvent'])->name('api.events.create');
Route::patch('/api/events/{id}/complete', [AnalyticsController::class, 'markEventCompleted'])->name('api.events.complete');

// Admin routes
Route::post('/admin/events', [EventController::class, 'store'])->name('admin.events.store');
Route::resource('events', EventController::class);

// Other routes
Route::get('/attendees', [AttendeeController::class, 'index'])->name('attendees.index');



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('admin/events', EventController::class);
    Route::get('/notifications', [DashboardController::class, 'notifications'])->name('notifications');
    Route::get('/calendar', [DashboardController::class, 'calendar'])->name('calendar');
    // You can add more admin routes here
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
