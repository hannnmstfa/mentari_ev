<?php

namespace App\Http\Controllers;

use App\Exports\LaporanExport;
use App\Models\barang_masuk;
use App\Models\barang_masuk_sparepart;
use App\Models\customer_service;
use App\Models\Pemasukan;
use App\Models\pengeluaran;
use App\Models\transaksi_jual;
use App\Models\transaksi_service;
use Carbon\Carbon as CarbonCarbon;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
     public function index(Request $request)
    {
        // Konversi input tanggal ke format yang sesuai
        $start_date = Carbon::createFromFormat('Y-m-d', $request->input('start_date', date('Y-m-01')))->startOfDay();
        $end_date = Carbon::createFromFormat('Y-m-d', $request->input('end_date', date('Y-m-t')))->endOfDay();

        // Generate all dates in range
        $dates = collect();
        $currentDate = Carbon::parse($start_date);
        $endDate = Carbon::parse($end_date);
        while ($currentDate <= $endDate) {
            $dates->push($currentDate->format('Y-m-d'));
            $currentDate->addDay();
        }

        // Get pemasukan from services (service dan sparepart)
        $serviceIncomes = customer_service::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date)
            ->selectRaw('DATE(created_at) as date, SUM(total_dibayar) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        // Get pemasukan dari penjualan sepeda
        $salesIncomes = Pemasukan::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date)
            ->selectRaw('DATE(created_at) as date, SUM(jumlah) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        // Get pengeluaran
        $expenses = pengeluaran::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date)
            ->selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        // Get pembelian (tetap dihitung untuk pendapatan)
        $materialPurchases = barang_masuk::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date)
            ->selectRaw('DATE(created_at) as date, SUM(total_bayar) as total')
            ->groupBy('date')
            ->pluck('total', 'date');
        

        $sparepartPurchases = barang_masuk_sparepart::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date)
            ->selectRaw('DATE(created_at) as date, SUM(total_bayar) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        // Compile report data
        $reportData = $dates->map(function ($date) use ($serviceIncomes, $salesIncomes, $expenses, $materialPurchases, $sparepartPurchases) {
            $pemasukan_sepeda = $salesIncomes[$date] ?? 0;
            $pemasukan_service = $serviceIncomes[$date] ?? 0;
            $pengeluaran = $expenses[$date] ?? 0;
          
            $pendapatan = ($pemasukan_sepeda + $pemasukan_service) - $pengeluaran;

            return [
                'date' => $date,
                'pemasukan_sepeda' => $pemasukan_sepeda,
                'pemasukan_service' => $pemasukan_service,
                'pengeluaran' => $pengeluaran,
                'pendapatan' => $pendapatan,
            ];
        });

        return view('laporan.index', compact('reportData', 'start_date', 'end_date'));
    }
    public function export(Request $request)
    {
        $start_date = $request->input('start_date', date('Y-m-01'));
        $end_date = $request->input('end_date', date('Y-m-t'));

        return Excel::download(
            new LaporanExport($start_date, $end_date),
            'laporan-keuangan-kotor-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
}
