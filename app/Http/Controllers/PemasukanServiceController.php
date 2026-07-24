<?php

namespace App\Http\Controllers;

use App\Exports\PemasukanServiceExport;
use App\Models\customer_service;
use App\Models\pemasukan_service;
use App\Models\sparepart;
use App\Models\transaksi_service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;

class PemasukanServiceController extends Controller
{
    public function index(Request $request)
    {
        // Ambil query pencarian dari request
        $search = $request->input('search');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Query data dengan filter pencarian
        $query = pemasukan_service::with(['customer_service', 'transaksi_service.sparepart']);
        // $query = pemasukan_service::all();

        if ($search) {
            $query->whereHas('customer_service', function ($q) use ($search) {
                $q->where('nama_customer', 'like', '%' . $search . '%')
                    ->orWhere('keterangan', 'like', '%' . $search . '%');
            })->orWhereHas('transaksi_service.sparepart', function ($q) use ($search) {
                $q->where('nama_sparepart', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan rentang tanggal jika ada
        if ($startDate && $endDate) {
            $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        // Paginate hasil query (15 item per halaman)
        $pemasukan = $query->paginate(15)->appends([
            'search' => $search,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
        $bulan = $request->bulan ?? date("Y-m");

        $history_transaksi = pemasukan_service::onlyTrashed()->where("created_at", "LIKE", $bulan . '%')->orderBy('created_at', 'asc')->get();
        // Kirim data ke view
        return view("pemasukan_service.index", compact("pemasukan", "search", "startDate", "endDate", "history_transaksi", "bulan"));
    }
    public function export(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $search = $request->input('search');

        return Excel::download(
            new PemasukanServiceExport($startDate, $endDate, $search),
            'pemasukan-service-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
    public function destroy($id)
    {
        // Cari data pemasukan service berdasarkan ID
        $pemasukanService = pemasukan_service::find($id);
        if ($pemasukanService->transaksi_service_id !== null) {
            $sparepart = sparepart::where('id', $pemasukanService->transaksi_service->sparepart_id)->first();
            // dd($product);
            $sparepart->stok_sparepart += $pemasukanService->transaksi_service->jumlah;
            $sparepart->save();
        }
        // Jika data tidak ditemukan, kembalikan pesan error
        if (!$pemasukanService) {
            return redirect()->route('pemasukan_service.index')
                ->with('error', 'Data pemasukan service tidak ditemukan.');
        }
        // Hapus data pemasukan service
        $pemasukanService->delete();
        customer_service::where('id', $pemasukanService->customer_service_id)->delete();
        transaksi_service::where('id', $pemasukanService->transaksi_service_id)->delete();
        // Redirect ke halaman index dengan pesan sukses
        Alert::success('Sukses', 'Berhasil Delete Pemasukan Service');
        return redirect()->route('pemasukan_service.index');
    }
}