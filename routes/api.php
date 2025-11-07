<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Pembeli\ProdukController as PembeliProdukController;
use App\Http\Controllers\Api\Pembeli\KategoriController as PembeliKategoriController;
use App\Http\Controllers\Api\Pembeli\KeranjangController as PembeliKeranjangController;
use App\Http\Controllers\Api\Pembeli\CheckoutController as PembeliCheckoutController;
use App\Http\Controllers\Api\Pembeli\TransaksiController as PembeliTransaksiController;
use App\Http\Controllers\Api\Penjual\ProdukController as PenjualProdukController;
use App\Http\Controllers\Api\Penjual\TransaksiController as PenjualTransaksiController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\Admin\DiskonController as AdminDiskonController;
use App\Http\Controllers\Api\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Api\Admin\TransaksiController as AdminTransaksiController;
use Illuminate\Support\Facades\Route;

// Public routes (tanpa auth)
Route::apiResource('produk', PembeliProdukController::class)->only(['index', 'show']);
Route::apiResource('kategori', PembeliKategoriController::class)->only(['index', 'show']);

// Auth routes (login, register) - TANPA middleware auth
Route::post('/auth/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/register', [AuthController::class, 'register'])->name('api.register');

// ==================== PROTECTED ROUTES (Butuh Auth) ====================
Route::middleware(['auth:sanctum'])->group(function () {

    // Auth management routes - HANYA di sini
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::post('/refresh-token', [AuthController::class, 'refreshToken'])->name('api.refresh-token');
    Route::post('/logout-all-devices', [AuthController::class, 'logoutAllDevices'])->name('api.logout-all-devices');

    // Routes untuk semua role yang sudah login


    // ==================== PEMBELI ROUTES ====================
    Route::middleware(['check.role:pembeli'])->prefix('pembeli')->name('api.pembeli.')->group(function () {

           // Count harus sebelum apiResource karena route order matters
           Route::get('/keranjang/count', [PembeliKeranjangController::class, 'count'])->name('keranjang.count');
           Route::apiResource('keranjang', PembeliKeranjangController::class);

        // Checkout
        Route::apiResource('checkout', PembeliCheckoutController::class)->only(['index', 'store']);
        Route::post('/checkout/calculate-discount', [PembeliCheckoutController::class, 'calculateDiscount'])->name('checkout.calculate-discount');

        // Transaksi
        Route::apiResource('transaksi', PembeliTransaksiController::class)->only(['index', 'show']);
        Route::post('/transaksi/{transaksi}/batalkan', [PembeliTransaksiController::class, 'batalkan'])->name('transaksi.batalkan');
        Route::put('/transaksi/{transaksi}/status', [PembeliTransaksiController::class, 'updateStatus'])->name('transaksi.update-status');
    });

    // ==================== PENJUAL ROUTES ====================
    Route::middleware(['check.role:penjual'])->prefix('penjual')->name('api.penjual.')->group(function () {

        // Produk
        Route::get('/produk/statistics', [PenjualProdukController::class, 'statistics'])->name('produk.statistics');
        Route::apiResource('produk', PenjualProdukController::class);

        // Transaksi
        Route::apiResource('transaksi', PenjualTransaksiController::class)->only(['index', 'show']);
        Route::put('/transaksi/{transaksi}/status-pengiriman', [PenjualTransaksiController::class, 'updateStatus'])->name('transaksi.update-status');
        Route::get('/transaksi-statistics', [PenjualTransaksiController::class, 'statistics'])->name('transaksi.statistics');
        Route::get('/recent-transactions', [PenjualTransaksiController::class, 'recentTransactions'])->name('transaksi.recent');
        Route::get('/sales-report', [PenjualTransaksiController::class, 'salesReport'])->name('transaksi.sales-report');
    });

    // ==================== ADMIN ROUTES ====================
    Route::middleware(['check.role:admin'])->prefix('admin')->name('api.admin.')->group(function () {

        // Users
        Route::apiResource('users', AdminUserController::class);
        Route::post('/users/{user}/make-member', [AdminUserController::class, 'makeMember'])->name('users.make-member');

        // Diskon
        Route::apiResource('diskons', AdminDiskonController::class);

        // Kategori
        Route::apiResource('kategoris', AdminKategoriController::class);

        // Transaksi
        Route::get('/transaksi/statistics', [AdminTransaksiController::class, 'statistics'])->name('transaksi.statistics');
        Route::apiResource('transaksi', AdminTransaksiController::class)->only(['index', 'show']);
        Route::put('/transaksi/{transaksi}/status', [AdminTransaksiController::class, 'updateStatus'])->name('transaksi.update-status');
    });

});
