<?php

use App\Http\Controllers\Admin\WebAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Redirect root to login page
Route::get('/', function () {
    return redirect()->route('admin.login');
});

// Autentikasi Web Admin
Route::get('/login', [WebAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/login', [WebAuthController::class, 'login']);
Route::post('/logout', [WebAuthController::class, 'logout'])->name('admin.logout');

// Halaman Admin & CRUD User (Terproteksi Middleware auth & admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/api-docs', [AdminDashboardController::class, 'apiDocs'])->name('api-docs');
    Route::resource('users', AdminDashboardController::class)->except(['index', 'show']);
});

