<?php

use App\Http\Controllers\Api\HotelController;
use Illuminate\Support\Facades\Route;

// This is the route your Flutter app will call
Route::get('/hotels', [HotelController::class, 'index']);
