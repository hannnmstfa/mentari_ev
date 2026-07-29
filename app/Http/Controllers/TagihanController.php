<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\tagihan;
use App\Models\transaksi_jual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class TagihanController extends Controller
{

    public function index()
    {
       
        return view("tagihan.index");
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:lunas,belum_lunas',
        ]);

        $tagihan = tagihan::findOrFail($id);
        $transaksiJual = $tagihan->transaksi_jual;

        if ($request->status === 'lunas') {
            // Hanya buat pemasukan jika status sebelumnya belum lunas
            if ($tagihan->status !== 'lunas') {
                Pemasukan::create([
                    'transaksi_jual_id' => $transaksiJual->id,
                    'jumlah' => $tagihan->tagihan,
                    'tanggal' => now(),
                ]);

                $pembeli = $transaksiJual->pembeli;
                $pembeli->total_dibayar += $tagihan->tagihan;
                $pembeli->save();
            }

            $tagihan->update([
                'status' => 'lunas',
                'tagihan' => 0,
            ]);

            $semuaLunas = $transaksiJual->tagihan()
                ->where('status', '!=', 'lunas')
                ->doesntExist();

            if ($semuaLunas) {
                $transaksiJual->update(['status' => 'lunas']);
            }
        } else {
            $tagihan->update(['status' => 'belum_lunas']);
        }

        return response()->json(['message' => 'Status berhasil diupdate!']);
    }

    public function destroy($id)
    {
        // Cari data tagihan berdasarkan ID
        $tagihan = tagihan::find($id);

        // Jika data tidak ditemukan, kembalikan pesan error
        if (!$tagihan) {
            return redirect()->route('tagihan.index')
                ->with('error', 'Data tagihan tidak ditemukan.');
        }

        // Hapus data tagihan
        $tagihan->delete();

        // Redirect ke halaman index dengan pesan sukses
        Alert::success('Sukses', 'Berhasil Delete Tagihan');
        return redirect()->route('tagihan.index');
    }
}