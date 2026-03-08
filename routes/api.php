<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Import Controllers
use App\Http\Controllers\Api\HotelController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- 1. PUBLIC ROUTES ---
// No token required for these endpoints
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Hotel Exploration & Discovery
Route::get('/hotels', [HotelController::class, 'index']);
Route::get('/hotels/search', [HotelController::class, 'search']);
Route::get('/hotels/{id}', [HotelController::class, 'show']);

// Metadata for the search page (Facilities, Locations, etc.)
Route::get('/search-page', [HotelController::class, 'getSearchMetadata']);

// --- 2. PROTECTED ROUTES (Requires Bearer Token) ---
Route::middleware('auth:sanctum')->group(function () {

    // --- User Profile & Account ---
    // Fetches the authenticated user's data
    Route::match(['post', 'put'], '/user/update', [UserController::class, 'update']);
    Route::get('/user', [UserController::class, 'show']);
    Route::post('/user/fcm-token', [UserController::class, 'updateFcmToken']);

    // --- Booking Management ---
    // List all bookings for the logged-in user
    Route::get('/bookings', [BookingController::class, 'index']);

    // Create a new booking
    Route::post('/bookings', [BookingController::class, 'store']);

    // Get specific booking details
    Route::get('/bookings/{id}', [BookingController::class, 'show']);

    // Upload payment receipt image
    Route::post('/bookings/{id}/upload-receipt', [BookingController::class, 'uploadReceipt']);

    // Cancel or complete a booking
    Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel']);
    Route::post('/bookings/{id}/complete', [BookingController::class, 'complete']);

    // Admin/Status updates
    Route::put('/bookings/{id}', [BookingController::class, 'updateStatus']);
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy']);

    // --- Notifications ---
    // Fetches the user's notification list
    Route::get('/notifications', [AuthController::class, 'notifications']);

    // --- Reviews & Ratings ---
    // Fetches reviews specifically for a hotel
    Route::get('/hotels/{id}/reviews', [HotelController::class, 'getReviews']);
    Route::post('/hotels/{id}/reviews', [HotelController::class, 'storeReview']);
    Route::get('/hotels/{id}/rating-summary', [HotelController::class, 'getRatingSummary']);

    // --- Logout ---
    // Revokes the current access token
    Route::post('/logout', [AuthController::class, 'logout']);
});

// --- 3. FALLBACK ---
// Returns JSON instead of an HTML redirect if a route is wrong or missing a token
Route::fallback(function(){
    return response()->json([
        'status' => 'error',
        'message' => 'Route not found or Unauthenticated. Please provide a valid Bearer Token.'
    ], 401);
});
