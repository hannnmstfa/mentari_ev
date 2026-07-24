<?php

namespace App\Http\Controllers;

use App\Models\barang_masuk;
use App\Models\barang_masuk_sparepart;
use App\Models\customer_service;
use App\Models\Pemasukan;
use App\Models\pengeluaran;
use App\Models\product;
use App\Models\sparepart;
use App\Models\transaksi_jual;
use App\Models\transaksi_service;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');

        // Tangani filter tanggal
        $filterStart = $request->input('start_date', Carbon::now()->subDays(6)->format('Y-m-d'));
        $filterEnd = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        // Validasi tanggal
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        // Konversi ke objek Carbon dan atur waktu mulai dan akhir hari
        $startDate = Carbon::parse($filterStart)->startOfDay(); // Mulai hari (00:00:00)
        $endDate = Carbon::parse($filterEnd)->endOfDay();       // Akhir hari (23:59:59)

        // Hitung transaksi dalam rentang tanggal
        $transaksiJual = transaksi_jual::whereBetween('created_at', [$startDate, $endDate])->count();
        $transaksiService = transaksi_service::whereBetween('created_at', [$startDate, $endDate])->count();

        // Data untuk chart
        $chartData = [
            'series' => [$transaksiJual, $transaksiService],
            'labels' => ['Transaksi Jual', 'Transaksi Service']
        ];

        // Total Summary (tetap tanpa filter)
        $stok = Product::count();
        $barang_masuk = barang_masuk::count();
        $barang_masuk_sparepart = barang_masuk_sparepart::count();
        $stok_sparepart = sparepart::count();

        return view("dashboard", compact(
            "stok",
            "barang_masuk",
            "barang_masuk_sparepart",
            "stok_sparepart",
            "chartData",
            "filterStart",
            "filterEnd"
        ));
    }
}