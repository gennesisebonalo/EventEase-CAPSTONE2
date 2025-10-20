<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\EventController;
use App\Models\EventCategory;
use App\Models\Venue;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::put('/profile', [AuthController::class, 'updateProfile']);

// Public events listing for mobile app
Route::get('/events', [EventController::class, 'apiIndex']);

// Categories API
Route::get('/categories', function() {
    $categories = EventCategory::select('id', 'name')->get();
    return response()->json(['data' => $categories]);
});

// Venues API
Route::get('/venues', function() {
    $venues = Venue::select('id', 'name', 'capacity', 'address')->get();
    return response()->json(['data' => $venues]);
});

// Notifications API (optionally filter by user_id)
Route::get('/notifications', function(Request $request) {
    $query = \App\Models\Notification::with(['event', 'user'])->orderBy('created_at', 'desc');
    if ($request->filled('user_id')) {
        $query->where('user_id', $request->integer('user_id'));
    }
    $notifications = $query->get()->map(function($n) {
        return [
            'id' => $n->id,
            'title' => $n->title,
            'message' => $n->message,
            'is_read' => $n->is_read,
            'created_at' => $n->created_at,
            'event' => [
                'id' => optional($n->event)->id,
                'title' => optional($n->event)->title,
                'start_time' => optional($n->event)->start_time,
            ]
        ];
    });
    return response()->json(['data' => $notifications]);
});
