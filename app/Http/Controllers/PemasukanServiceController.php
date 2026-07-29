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
        // Kirim data ke view
        return view("pemasukan_service.index");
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
        $pemasukanService = pemasukan_service::findOrFail($id);
        if ($pemasukanService->transaksi_service_id !== null) {
            foreach ($pemasukanService->transaksi_service->sparepart_service as $sparepart_service) {
                $sparepart = $sparepart_service->sparepart;
                $sparepart->stok_sparepart += $pemasukanService->transaksi_service->jumlah;
                $sparepart->save();
            }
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