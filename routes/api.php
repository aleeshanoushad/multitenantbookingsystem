<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Protected v1 API routes using Laravel Sanctum
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    Route::get('bookings', [\App\Http\Controllers\Api\V1\BookingController::class, 'index']);
    Route::post('bookings', [\App\Http\Controllers\Api\V1\BookingController::class, 'store']);
    Route::get('bookings/{id}', [\App\Http\Controllers\Api\V1\BookingController::class, 'show']);
    Route::put('bookings/{id}', [\App\Http\Controllers\Api\V1\BookingController::class, 'update']);
    Route::delete('bookings/{id}', [\App\Http\Controllers\Api\V1\BookingController::class, 'destroy']);

    Route::get('analytics/bookings', [\App\Http\Controllers\Api\V1\AnalyticsController::class, 'bookings']);
    Route::get('tenants', [\App\Http\Controllers\Api\V1\AnalyticsController::class, 'ListOfTenants']);
});
