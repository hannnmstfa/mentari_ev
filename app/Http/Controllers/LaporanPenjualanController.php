<?php

namespace App\Http\Controllers;

use App\Exports\LaporanPenjualanExport;
use App\Models\pemasukan_service;
use App\Models\pengeluaran;
use App\Models\transaksi_jual;
use App\Models\transaksi_service;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanPenjualanController extends Controller
{
    public function index(Request $request)
    {
        // abort(404, "Halaman sedang diperbaiki");
        $start_date = $request->input('start_date', date('Y-m-01'));
        $end_date = $request->input('end_date', date('Y-m-t'));
        $transaksi_jual = transaksi_jual::with(['transaksi_jual_items.product', 'pembeli'])
            ->whereBetween('created_at', [$start_date, $end_date])
            ->where('status', 'lunas')
            ->get();
        $trx_service = transaksi_service::with(['sparepart_service.sparepart', 'customer_service'])
            ->whereBetween('created_at', [$start_date, $end_date])
            ->get();
        $pengeluarans = pengeluaran::whereBetween('created_at', [$start_date, $end_date])
            ->get();
        return view('laporan_penjualan.index', compact('start_date', 'end_date', 'transaksi_jual', 'trx_service', 'pengeluarans'));

        // Transaksi Penjualan Produk
        //  $transaksi_jual = transaksi_jual::with(['transaksi_jual_items.product'])
        //     ->where('status', 'lunas')
        //     ->whereDate('transaksi_jual.updated_at', '>=', $start_date) // Tentukan tabelnya
        //     ->whereDate('transaksi_jual.updated_at', '<=', $end_date)   // Tentukan tabelnya
        //     ->join('pembeli', 'transaksi_jual.pembeli_id', '=', 'pembeli.id')
        //     ->orderBy('pembeli.no_pembelian', 'asc')
        //     ->orderBy('transaksi_jual.updated_at', 'asc')
        //     ->select('transaksi_jual.*')
        //     ->get()
        //     ->map(function ($item) {
        //         $item->laba = ($item->subtotal - ($item->product->harga_beli * $item->jumlah));
        //         return $item;
        //     });

        // // Transaksi Service dengan Sparepart
        // $transaksi_service = transaksi_service::with(['sparepart_service', 'customer_service'])
        //     ->whereDate('updated_at', '>=', $start_date)
        //     ->whereDate('updated_at', '<=', $end_date)
        //     ->get()
        //     ->map(function ($item) {
        //         $hargaBeli = $item->sparepart->harga_beli_sparepart ?? 0;
        //         $item->laba = ($item->subtotal + $item->biaya_service) - ($hargaBeli * $item->jumlah);
        //         $item->is_sparepart = true;
        //         $item->tanggal = $item->updated_at;
        //         return $item;
        //     });

        // // Transaksi Service TANPA Sparepart (Service Only)
        // $service_only = pemasukan_service::with('customer_service')
        //     ->whereNull('transaksi_service_id')
        //     ->whereDate('created_at', '>=', $start_date)
        //     ->whereDate('created_at', '<=', $end_date)
        //     ->get()
        //     ->map(function ($item) {
        //         $item->laba = $item->customer_service->total_dibayar;
        //         $item->is_sparepart = false;
        //         $item->biaya_service = $item->customer_service->total_dibayar;
        //         $item->tanggal = $item->created_at;
        //         return $item;
        //     });

        // // Gabungkan dan urutkan berdasarkan no_service & tanggal

        // $all_services = $transaksi_service->merge($service_only)
        //     ->sortBy(function ($item) {
        //         return [
        //             (int) $item->customer_service->no_service,
        //             $item->tanggal
        //         ];
        //     }, SORT_REGULAR)
        //     ->values();
        // $pengeluaran = pengeluaran::whereDate('created_at', '>=', $start_date)
        //     ->whereDate('created_at', '<=', $end_date)
        //     ->orderBy('created_at', 'asc')
        //     ->get();
        // // Hitung total laba
        // $totalLabaSepeda = $transaksi_jual->sum('laba');
        // $totalLabaService = $all_services->sum('laba');
        // $totalLaba = $totalLabaSepeda + $totalLabaService;
        // // Hitung total pengeluaran
        // $totalPengeluaran = pengeluaran::whereDate('created_at', '>=', $start_date)
        //     ->whereDate('created_at', '<=', $end_date)
        //     ->sum('total');

        // // Hitung laba bersih
        // $labaBersih = ($totalLabaSepeda + $totalLabaService) - $totalPengeluaran;
        // return view('laporan_penjualan.index', compact(
        //     'transaksi_jual',
        //     'all_services',
        //     'start_date',
        //     'end_date',
        //     'totalLabaSepeda',
        //     'totalLabaService',
        //     'totalLaba',
        //     'pengeluaran',
        //     'totalPengeluaran',
        //     'labaBersih'
        // ));
    }
    // In LaporanPenjualanController.php
    public function export(Request $request)
    {
        $start_date = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $end_date = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        // Debug to check the dates
        // dd($start_date, $end_date);

        return Excel::download(new LaporanPenjualanExport($start_date, $end_date), 'laporan_penjualan.xlsx');
    }
}