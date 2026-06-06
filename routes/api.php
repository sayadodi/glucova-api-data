<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\HealthPredictionApiController;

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

// Health check publik untuk testing deploy dan monitoring ringan.
Route::get('/health', fn () => response()->json([
    'success' => true,
    'message' => 'Glucova API is running',
]));

// Rute API Autentikasi Publik
Route::post('/register', [ApiAuthController::class, 'register']);
Route::post('/login', [ApiAuthController::class, 'login']);

// Rute API Terproteksi (Bearer Token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [ApiAuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Prediksi Kesehatan API
    Route::post('/health-predictions', [HealthPredictionApiController::class, 'store']);
    Route::get('/health-predictions', [HealthPredictionApiController::class, 'index']);
});
