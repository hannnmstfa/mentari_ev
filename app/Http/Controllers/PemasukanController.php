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
        // Ambil query pencarian dari request
        $search = $request->input('search');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Query data dengan filter pencarian
          $query = Pemasukan::with(['transaksi_jual.product', 'transaksi_jual.pembeli'])
            ->join('transaksi_jual', 'pemasukan.transaksi_jual_id', '=', 'transaksi_jual.id')
            ->join('pembeli', 'transaksi_jual.pembeli_id', '=', 'pembeli.id')
            ->orderBy('pembeli.no_pembelian', 'asc') // Urutkan dari nomor terkecil
            ->select('pemasukan.*'); // penting agar tidak bentrok dengan kolom join


        if ($search) {
            // Pecah kata kunci pencarian menjadi array
            $keywords = explode(' ', $search);

            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->where(function ($subQuery) use ($keyword) {
                        $subQuery->whereHas('transaksi_jual.pembeli', function ($q) use ($keyword) {
                            $q->where('nama_pembeli', 'like', '%' . $keyword . '%');
                        })->orWhereHas('transaksi_jual.product', function ($q) use ($keyword) {
                            $q->where('nama', 'like', '%' . $keyword . '%');
                        });
                    });
                }
            });
        }

        // Filter berdasarkan rentang tanggal jika ada
        if ($startDate && $endDate) {
            $query->whereBetween(DB::raw('DATE(updated_at)'), [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('updated_at', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('updated_at', '<=', $endDate);
        }

        // Paginate hasil query (15 item per halaman)
        $pemasukan = $query->paginate(perPage: 15)->appends([
            'search' => $search,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
        $bulan = $request->bulan ?? date("Y-m");

        $history_transaksi = Pemasukan::onlyTrashed()->where("created_at", "LIKE", $bulan . '%')->orderBy('created_at', 'asc')->get();
        // dd($history_transaksi);
        // Kirim data ke view
        return view("pemasukan.index", compact("pemasukan", "search", "startDate", "endDate", "history_transaksi", "bulan"));
    }
    public function export(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $search = $request->input('search');

        return Excel::download(
            new PemasukanExport($startDate, $endDate, $search),
            'pemasukan-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
    public function destroy($id)
    {

        // Cari data pemasukan berdasarkan ID
        $pemasukan = Pemasukan::find($id);
        $product = product::where('id', $pemasukan->transaksi_jual->product_id)->first();
        // dd($product);
        $product->stok += $pemasukan->transaksi_jual->jumlah;
        $product->save();
        // Jika data tidak ditemukan, kembalikan pesan error
        if (!$pemasukan) {
            return redirect()->route('pemasukan.index')
                ->with('error', 'Data pemasukan tidak ditemukan.');
        }
        transaksi_jual::where('id', $pemasukan->transaksi_jual_id)->delete();
        // Hapus data pemasukan
        Pembeli::where('id', $pemasukan->transaksi_jual->pembeli_id)->delete();
        tagihan::where('transaksi_jual_id',$pemasukan->transaksi_jual_id)->delete();
        $pemasukan->delete();

        // Redirect ke halaman index dengan pesan sukses
        Alert::success('Sukses', 'Berhasil Delete Pemasukan');
        return redirect()->route('pemasukan.index');
    }
}
