<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// =============================================
// AUTH ROUTES (guest only)
// =============================================
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
     ->middleware('auth')
     ->name('logout');

// =============================================
// AUTHENTICATED ROUTES
// =============================================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // ---- Kategori ----
    Route::resource('kategori', KategoriController::class);
    Route::patch('kategori/{kategori}/toggle-status',
        [KategoriController::class, 'toggleStatus']
    )->name('kategori.toggle-status');

    // ---- Supplier ----
    Route::resource('supplier', SupplierController::class);
    Route::patch('supplier/{supplier}/toggle-status',
        [SupplierController::class, 'toggleStatus']
    )->name('supplier.toggle-status');

    // ---- Barang ----
    Route::resource('barang', BarangController::class);
    Route::patch('barang/{barang}/toggle-status',
        [BarangController::class, 'toggleStatus']
    )->name('barang.toggle-status');

    // ---- Barang Masuk ----
    Route::resource('barang-masuk', BarangMasukController::class);

    // ---- Barang Keluar ----
    Route::resource('barang-keluar', BarangKeluarController::class);

    // ---- Laporan ----
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/stok',   [LaporanController::class, 'stok'])->name('stok');
        Route::get('/masuk',  [LaporanController::class, 'masuk'])->name('masuk');
        Route::get('/keluar', [LaporanController::class, 'keluar'])->name('keluar');

        // Cetak (halaman print)
        Route::get('/cetak-masuk/{id}',  [LaporanController::class, 'cetakMasuk'])->name('cetak-masuk');
        Route::get('/cetak-keluar/{id}', [LaporanController::class, 'cetakKeluar'])->name('cetak-keluar');

        // Export Excel
        Route::get('/export/stok/excel',   [LaporanController::class, 'exportStokExcel'])->name('export-stok-excel');
        Route::get('/export/masuk/excel',  [LaporanController::class, 'exportMasukExcel'])->name('export-masuk-excel');
        Route::get('/export/keluar/excel', [LaporanController::class, 'exportKeluarExcel'])->name('export-keluar-excel');

        // Export PDF
        Route::get('/export/stok/pdf',    [LaporanController::class, 'exportStokPdf'])->name('export-stok-pdf');
        Route::get('/export/masuk/pdf',   [LaporanController::class, 'exportMasukPdf'])->name('export-masuk-pdf');
        Route::get('/export/keluar/pdf',  [LaporanController::class, 'exportKeluarPdf'])->name('export-keluar-pdf');
    });

    // ---- User Management (Admin only) ----
    Route::middleware('role:admin')->group(function () {
        Route::resource('user', UserController::class)->except(['show']);
        Route::patch('user/{user}/toggle-status',
            [UserController::class, 'toggleStatus']
        )->name('user.toggle-status');

        Route::get('audit-trail', [\App\Http\Controllers\AuditTrailController::class, 'index'])->name('audit-trail.index');
    Route::get('audit-trail/{id}', [\App\Http\Controllers\AuditTrailController::class, 'show'])->name('audit-trail.show');
    });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
});
