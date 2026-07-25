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
    // 
    Route::post('/transaksi_service/cari', [TransaksiServiceController::class, 'cariproduk'])->name('transaksi_service.cari');

    Route::resource('/transaksi_service', TransaksiServiceController::class)->except('show');
    // routes/web.php

    Route::resource('/transaksi_jual', TransaksiJualController::class)->except('show');
    Route::get('/transaksi_jual/search', [TransaksiJualController::class, 'search'])->name('search');
    Route::get('/search_modal', [TransaksiJualController::class, 'search_modal']);
    Route::post('/transaksi_jual/cari', [TransaksiJualController::class, 'cariproduk'])->name('transaksi_jual.cari');
    Route::resource('/pemasukan', PemasukanController::class)->except('show');
    Route::post('/pemasukan', [PemasukanController::class, 'index'])->name('pemasukan.index');
    Route::get('/pemasukan/export', [PemasukanController::class, 'export'])->name('pemasukan.export');
    Route::resource('/user', UserController::class);
    Route::resource('/pemasukan_service', PemasukanServiceController::class)->except('show');
    Route::post('/pemasukan_service', [PemasukanServiceController::class, 'index'])->name('pemasukan_service.index');

    Route::get('/pemasukan-service/export', [PemasukanServiceController::class, 'export'])->name('pemasukan_service.export');
    Route::resource('/tagihan', TagihanController::class);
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
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    Route::get('/laporan-penjualan', [LaporanPenjualanController::class, 'index'])->name('laporan-penjualan.index');
    Route::get('/laporan-penjualan/export', [LaporanPenjualanController::class, 'export'])->name('laporan-penjualan.export');
    // batas

    // Route Khusus Admin
    Route::group([
        'middleware' => function ($request, $next) {
            // Cek Role Admin
            if (Auth::check() && Auth::user()->role !== 'superadmin') {
                // Alert ketika akses ditolak
                Alert::error('Akses Ditolak', 'Anda Tidak Memiliki Izin Akses Halaman Tersebut');
                return redirect()->back();
            }
            return $next($request);
        }
    ], function () {
        Route::resource('/stok', StokController::class)->names('stok');
        Route::resource('/barang-masuk', BarangMasukController::class)->names('barang_masuk');

        Route::resource('/laporan', LaporanController::class);

        Route::resource('/sparepart/barang_masuk_sparepart', SparepartMasukController::class);
        Route::resource('/sparepart/stok_sparepart', SparepartController::class);
    });
});

require __DIR__ . '/auth.php';