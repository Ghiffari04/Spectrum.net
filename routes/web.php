<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| 1. ROUTE USER (TAMPILAN WIFI)
|--------------------------------------------------------------------------
*/
// Halaman Login User (Halaman Utama)
Route::get('/', [UserController::class, 'loginForm'])->name('wifi.login');
// Proses Login User
Route::post('/login-wifi', [UserController::class, 'processLogin'])->name('process.login');
// Fallback GET untuk mencegah error 405 jika user refresh halaman login
Route::get('/login-wifi', function () {
    return redirect()->route('wifi.login');
});
// Halaman Sukses
Route::get('/success', [UserController::class, 'successPage'])->name('wifi.success')->middleware('check.duration');


/*
|--------------------------------------------------------------------------
| 2. ROUTE AUTH ADMIN (LOGIN & LOGOUT)
|--------------------------------------------------------------------------
*/
// Form Login Admin (PENTING: name harus 'login' agar middleware tau arahnya)
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login');

// Proses Login Admin (POST)
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.process');

// Proses Logout Admin
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');


/*
|--------------------------------------------------------------------------
| 3. ROUTE ADMIN DASHBOARD (DILINDUNGI PASSWORD)
|--------------------------------------------------------------------------
| Semua route di dalam grup ini hanya bisa dibuka kalau sudah login.
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard Admin
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    // Halaman Setting Voucher
    Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');

    // Proses Generate Voucher (POST)
    Route::post('/admin/generate-voucher', [AdminController::class, 'storeVoucher'])->name('admin.vouchers');

    // Delete User (Non Active)
    Route::delete('/admin/delete-user/{id}', [AdminController::class, 'deleteUser'])->name('admin.deleteUser');

    // Network Simulator
    Route::get('/admin/simulator', [AdminController::class, 'simulator'])->name('admin.simulator');


});
