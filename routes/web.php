<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\GedungController;
use App\Http\Controllers\LantaiController;
// Use fully-qualified class names for admin controllers to avoid import issues
// (referenced below as strings)
// Halaman utama (public)
Route::get('/', [GedungController::class, 'index']);

// Admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin',                        [DashboardController::class, 'index']);
    Route::get('/admin/dashboard',              [DashboardController::class, 'index']);
    Route::get('/admin/gedung',                 [GedungController::class, 'adminIndex']);
    Route::get('/admin/gedung/create',          [GedungController::class, 'create']);
    Route::post('/admin/gedung/store',          [GedungController::class, 'store']);
    Route::get('/admin/gedung/edit/{id}',       [GedungController::class, 'edit']);
    Route::post('/admin/gedung/update/{id}',    [GedungController::class, 'update']);
    Route::get('/admin/gedung/delete/{id}',     [GedungController::class, 'destroy']);
    Route::get('/admin/booking',                [BookingController::class, 'index']);
    Route::get(
        '/booking/{id}',
        [BookingController::class, 'create']
    );
    Route::get(
        '/admin/laporan',
        [DashboardController::class, 'laporan']
    );
    Route::get('/admin/booking/approve/{id}',   [BookingController::class, 'approve']);
    Route::get('/admin/booking/reject/{id}',    [BookingController::class, 'reject']);
    Route::get('/admin/pelanggan',              [DashboardController::class, 'pelanggan']);
    Route::get('/admin/laporan',                [DashboardController::class, 'laporan']);
    Route::get('/admin/pengaturan',             [DashboardController::class, 'pengaturan']);
    Route::get('/admin/lantai', [LantaiController::class, 'index']);
    Route::get('/admin/lantai/create', [LantaiController::class, 'create']);
    Route::post('/admin/lantai/store', [LantaiController::class, 'store']);
    Route::get('/admin/lantai/edit/{id}', [LantaiController::class, 'edit']);
    Route::post('/admin/lantai/update/{id}', [LantaiController::class, 'update']);
    Route::get('/admin/lantai/delete/{id}', [LantaiController::class, 'destroy']);
    //Route::get('/admin/lantai', [LantaiController::class, 'index']);
    //Route::get('/admin/lantai/create', [LantaiController::class, 'create']);
    //Route::post('/admin/lantai/store', [LantaiController::class, 'store']);
    //Route::get('/admin/lantai/edit/{id}', [LantaiController::class, 'edit']);
    //Route::post('/admin/lantai/update/{id}', [LantaiController::class, 'update']);
    //oute::get('/admin/lantai/delete/{id}', [LantaiController::class, 'destroy']);
});


// Owner routes
Route::middleware(['auth', 'role:admin,owner'])->group(function () {
    Route::get('/owner',                    [OwnerController::class, 'index']);
    Route::get('/owner/statistik',          [OwnerController::class, 'statistik']);
    Route::get('/owner/laporan-booking',    [OwnerController::class, 'laporanBooking']);
    Route::get('/owner/laporan-pendapatan', [OwnerController::class, 'laporanPendapatan']);
    Route::get('/owner/gedung',             [OwnerController::class, 'gedung']);
});

// Pelanggan routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/booking/{id}', [BookingController::class, 'create']);
    Route::post('/booking/store', [BookingController::class, 'store']);

    Route::get('/my-bookings', [BookingController::class, 'myBookings']);
    Route::get('/riwayat', [BookingController::class, 'riwayat']);

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

// Profile (default Laravel)
Route::middleware('auth')->group(function () {
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
