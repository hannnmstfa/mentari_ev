<?php

use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\CetakController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PemasukanServiceController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\SparepartMasukController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\TransaksiJualController;
use App\Http\Controllers\TransaksiServiceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use RealRashid\SweetAlert\Facades\Alert;

Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('/');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pemasukan/export', [PemasukanController::class, 'export'])->name('pemasukan.export');

    Route::get('/pemasukan-service/export', [PemasukanServiceController::class, 'export'])->name('pemasukan_service.export');
    Route::resource('/pengeluaran', PengeluaranController::class)->except('show');
    Route::post('/pengeluaran/history', [PengeluaranController::class, 'history'])->name('pengeluaran.history');
    Route::post('/pengeluaran/filter', [PengeluaranController::class, 'filter'])->name('pengeluaran.filter');
    Route::get('/pengeluaran/export', [PengeluaranController::class, 'export'])->name('pengeluaran.export');
    // Route untuk cetak
    // Route untuk tampilan cetak
    Route::get('/cetak/pembelian/{no_pembelian}', [CetakController::class, 'cetakPembelian'])
        ->name('cetak.pembelian');

    Route::get('/cetak/service/{no_service}', [CetakController::class, 'cetakService'])
        ->name('cetak.service');

    // Route untuk generate PDF
    Route::get('/nota/pembelian/{no_pembelian}/pdf', [NotaController::class, 'generateNotaPembelian'])
        ->name('nota.pdf.pembelian');

    Route::get('/nota/service/{no_service}/pdf', [NotaController::class, 'generateNotaService'])
        ->name('nota.pdf.service');
    // Route untuk halaman cetak pembelian
    Route::get('/nota/cetak/pembelian/{no_pembelian}', [CetakController::class, 'cetakPembelian'])->name('nota.cetak.pembelian');

    // Route untuk halaman cetak service
    Route::get('/nota/cetak/service/{no_service}', [CetakController::class, 'cetakService'])->name('nota.cetak.service');
    // batas

    // Route Khusus Admin
    Route::group([
        'middleware' => function ($request, $next) {
            // Cek Role Admin
            if (Auth::check() && Auth::user()->role !== 'superadmin') {
                // Alert ketika akses ditolak
                abort(403, "Anda tidak diizinkan mengakses halaman ini");
            }
            return $next($request);
        }
    ], function () {
        Route::resource('/user', UserController::class)->names('user');
        Route::prefix('sepeda-listrik')->group(function () {
            Route::resource('/stok', StokController::class)->names('stok')->except('show');
            Route::resource('/barang-masuk', BarangMasukController::class)->names('barang_masuk')->except('show');
        });
        Route::prefix('sparepart')->group(function () {
            Route::resource('/barang_masuk', SparepartMasukController::class)->names('barang_masuk_sparepart')->except('show');
            Route::resource('/stok', SparepartController::class)->names('stok_sparepart')->except('show');
        });
        Route::prefix('/laporan')->group(function () {
            Route::resource('/pendapatan', LaporanController::class)->names('laporan');
            Route::get('/pendapatan/export', [LaporanController::class, 'export'])->name('laporan.export');
            Route::get('/laba', [LaporanPenjualanController::class, 'index'])->name('laporan-penjualan.index');
            Route::get('/laba/export', [LaporanPenjualanController::class, 'export'])->name('laporan-penjualan.export');
        });
    });

    Route::prefix('transaksi')->group(function () {
        Route::resource('/penjualan-sepeda', TransaksiJualController::class)->except('show')->names('transaksi_jual');
        Route::resource('/sparepart_service', TransaksiServiceController::class)->except('show')->names('transaksi_service');
    });
    Route::prefix('pemasukan')->group(function () {
        Route::resource('/sepeda', PemasukanController::class)->except('show', 'create', 'store')->names('pemasukan');
        Route::resource('/sparepart-service', PemasukanServiceController::class)->except('show', 'create')->names('pemasukan_service');
    });
    Route::resource('/tagihan', TagihanController::class)->names('tagihan');
});

require __DIR__ . '/auth.php';