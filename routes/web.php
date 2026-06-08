<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\Admin\BarangMasukController;
use App\Http\Controllers\Admin\BarangKeluarController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\BarangRusakController;
use App\Http\Controllers\Admin\StockOpnameController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LaporanController;

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Main application routes
Route::middleware(['auth', 'check.active'])->group(function () {

    // Dashboard (semua role)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ==========================================
    // SEMUA ROLE: Peminjaman (data di-scope di controller)
    // ==========================================
    Route::resource('peminjaman', PeminjamanController::class)->only(['index', 'create', 'store', 'show']);

    // ==========================================
    // SUPER-ADMIN + ADMIN-INVENTARIS + PETUGAS-GUDANG
    // Transaksi harian & stok
    // ==========================================
    Route::middleware('role:super-admin|admin-inventaris|petugas-gudang')->group(function () {
        Route::resource('barang-masuk', BarangMasukController::class)->only(['index', 'store', 'show', 'destroy']);
        Route::resource('barang-keluar', BarangKeluarController::class)->only(['index', 'store', 'show', 'destroy']);
        Route::resource('stock-opname', StockOpnameController::class)->only(['index', 'create', 'store', 'show']);
    });

    // ==========================================
    // SUPER-ADMIN + ADMIN-INVENTARIS
    // Data Master, Barang CRUD, Kondisi, Pengembalian
    // ==========================================
    Route::middleware('role:super-admin|admin-inventaris')->group(function () {
        // Barang (full CRUD)
        Route::resource('barang', BarangController::class);
        Route::post('barang/{barang}/restore', [BarangController::class, 'restore'])->name('barang.restore');
        Route::get('barang/{barang}/generate-qr', [BarangController::class, 'generateQr'])->name('barang.qr');

        // Master Data
        Route::resource('kategori', KategoriController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('supplier', SupplierController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('lokasi', LokasiController::class)->only(['index', 'store', 'update', 'destroy']);

        // Kondisi & Stok (full)
        Route::resource('barang-rusak', BarangRusakController::class)->only(['index', 'store', 'show']);
        Route::patch('barang-rusak/{barang_rusak}/status', [BarangRusakController::class, 'updateStatus'])->name('barang-rusak.update-status');

        // Pengembalian
        Route::resource('pengembalian', PengembalianController::class)->only(['index', 'store', 'show']);

        // Peminjaman: Approve/Reject/Delete
        Route::post('peminjaman/{peminjaman}/approve', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::post('peminjaman/{peminjaman}/reject', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
        Route::delete('peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    });

    // ==========================================
    // SUPER-ADMIN + ADMIN-INVENTARIS + PIMPINAN
    // Laporan & Audit
    // ==========================================
    Route::middleware('role:super-admin|admin-inventaris|pimpinan')->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/barang', [LaporanController::class, 'barang'])->name('barang');
        Route::get('/barang-masuk', [LaporanController::class, 'barangMasuk'])->name('barang-masuk');
        Route::get('/barang-keluar', [LaporanController::class, 'barangKeluar'])->name('barang-keluar');
        Route::get('/peminjaman', [LaporanController::class, 'peminjaman'])->name('peminjaman');
        Route::get('/barang-rusak', [LaporanController::class, 'barangRusak'])->name('barang-rusak');
        Route::get('/stock-opname', [LaporanController::class, 'stockOpname'])->name('stock-opname');
        Route::get('/audit-log', [LaporanController::class, 'auditLog'])->name('audit-log');
    });

    // ==========================================
    // SUPER-ADMIN ONLY
    // Manajemen User
    // ==========================================
    Route::middleware('role:super-admin')->group(function () {
        Route::resource('user', UserController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);
        Route::post('user/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('user.toggle-active');
    });
});
