<?php

namespace App\Http\Controllers;

use App\Exports\PemasukanExport;
use App\Models\customer_service;
use App\Models\Pemasukan;
use App\Models\pembeli;
use App\Models\tagihan;
use App\Models\transaksi_jual;
use Illuminate\Http\Request;
use App\Models\product;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;

class PemasukanController extends Controller
{
    public function index(Request $request)
    {
        // Kirim data ke view
        return view("pemasukan.index");
    }
    public function export(Request $request)
    {
        // dd($request->all());
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        return Excel::download(
            new PemasukanExport($startDate, $endDate),
            'pemasukan-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
    public function destroy($id)
    {

        // Cari data pemasukan berdasarkan ID
        $pemasukan = Pemasukan::with(['transaksi_jual.pembeli', 'transaksi_jual.transaksi_jual_items'])->findOrFail($id);
        $tagihan = tagihan::where('transaksi_jual_id', $pemasukan->transaksi_jual_id)->first();
        foreach ($pemasukan->transaksi_jual->transaksi_jual_items as $product) {
            // dd($product);
            $product->product->stok += $product->jumlah;
            $product->product->save();
        }
        $pemasukan->transaksi_jual->pembeli->delete();
        $pemasukan->transaksi_jual->delete();
        $tagihan->delete();
        $pemasukan->delete();

        // Redirect ke halaman index dengan pesan sukses
        Alert::success('Sukses', 'Berhasil Delete Pemasukan');
        return redirect()->route('pemasukan.index');
    }
}
