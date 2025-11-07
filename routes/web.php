<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// Landing page
Route::get('/', function () {
    return view('dashboard.utama');
})->name('home');

// Auth pages
Route::get('/auth', function () {
    return view('auth.login-register');
})->name('auth');

// Dashboard routes with token-based authentication
Route::get('/dashboard/seller', [DashboardController::class, 'seller'])->name('dashboard.seller');
Route::get('/dashboard/seller/produk', [DashboardController::class, 'produkIndex'])->name('dashboard.seller.produk');
Route::get('/dashboard/seller/produk/create', [DashboardController::class, 'produkCreate'])->name('dashboard.seller.produk.create');
Route::get('/dashboard/seller/produk/{id}/edit', [DashboardController::class, 'produkEdit'])->name('dashboard.seller.produk.edit');
Route::get('/dashboard/seller/transaksi', [DashboardController::class, 'transaksiIndex'])->name('seller.transaksi.index');
Route::get('/dashboard/seller/transaksi/{transaksi}', [DashboardController::class, 'transaksiDetail'])->name('seller.transaksi.detail');
Route::get('/dashboard/seller/statistik', [DashboardController::class, 'statistik'])->name('dashboard.seller.statistik');

Route::get('/dashboard/buyer', [DashboardController::class, 'buyer'])->name('dashboard.buyer');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// ==================== ADMIN ROUTES ====================
Route::prefix('dashboard/admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    // Users
    Route::get('/users', [DashboardController::class, 'usersIndex'])->name('users.index');
    Route::get('/users/create', [DashboardController::class, 'usersCreate'])->name('users.create');
    Route::get('/users/{id}/edit', [DashboardController::class, 'usersEdit'])->name('users.edit');

    // Diskons
    Route::get('/diskons', [DashboardController::class, 'diskonsIndex'])->name('diskons.index');
    Route::get('/diskons/create', [DashboardController::class, 'diskonsCreate'])->name('diskons.create');
    Route::get('/diskons/{id}', [DashboardController::class, 'diskonsShow'])->name('diskons.show');
    Route::get('/diskons/{id}/edit', [DashboardController::class, 'diskonsEdit'])->name('diskons.edit');

    // Kategoris
    Route::get('/kategoris', [DashboardController::class, 'kategorisIndex'])->name('kategoris.index');
    Route::get('/kategoris/create', [DashboardController::class, 'kategorisCreate'])->name('kategoris.create');
    Route::get('/kategoris/{id}/edit', [DashboardController::class, 'kategorisEdit'])->name('kategoris.edit');

    // Transaksi
    Route::get('/transaksi', [DashboardController::class, 'transaksiAdminIndex'])->name('transaksi.index');
    Route::get('/transaksi/{id}', [DashboardController::class, 'transaksiAdminShow'])->name('transaksi.show');
});

// Define a simple login route untuk menghindari error
Route::get('/login', function () {
    return redirect('/auth');
})->name('login');

// Fallback untuk undefined web routes
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Endpoint tidak ditemukan. Gunakan API routes.'
    ], 404);
});
