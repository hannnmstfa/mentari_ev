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
            'nominal' => 'required|integer',
        ], [
            'nominal.*' => 'Data tidak sesuai',
        ]);

        $tagihan = tagihan::with('transaksi_jual')->findOrFail($id);
        $transaksiJual = $tagihan->transaksi_jual;
        $pembeli = $transaksiJual->pembeli;
        if ($transaksiJual->status == 'lunas' || $tagihan->status == 'lunas') {
            $tagihan->status = 'lunas';
            $tagihan->save();
            $transaksiJual->status = 'lunas';
            $transaksiJual->save();
            $pembeli->total_dibayar = $transaksiJual->total_harga;
            $pembeli->save();
            Alert::info('Informasi !!!', 'Tagihan sudah lunas...');
            return back();
        }
        Pemasukan::create([
            'transaksi_jual_id' => $transaksiJual->id,
            'jumlah' => $request->nominal,
        ]);
        $sisaTagihan = $tagihan->tagihan - $request->nominal;
        if ($sisaTagihan <= 0) {
            $tagihan->update([
                'status' => 'lunas',
                'tagihan' => 0,
            ]);
            $transaksiJual->status = 'lunas';
            $transaksiJual->save();
            $pembeli->total_dibayar = $transaksiJual->total_harga;
            $pembeli->save();
        } else {
            $tagihan->update([
                'tagihan' => $sisaTagihan,
            ]);
            $pembeli->total_dibayar += $request->nominal;
            $pembeli->save();
        }
        Alert::success('Sukses', 'Berhasil menyimpan pembaruan tagihan...');
        return back();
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