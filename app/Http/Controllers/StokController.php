<?php

namespace App\Http\Controllers;


use App\Models\product;

use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class StokController extends Controller
{
      public function index()
    {
        $stok = product::orderBy('kode_barang', 'asc')->get();

        // Kirim data ke view
        return view("stok.index", compact("stok"));
    }

    public function edit(string $id)
    {

        $product = product::find($id);

        return view('stok.edit', compact('product',));
    }
    public function update(Request $request, $id)
    {

        $stok = product::find($id);
        $request->validate([
            "kode_barang" => "required|string|max:225",
            "nama" => "required|string|max:225",
            "warna" => "required|string|max:225",
            "gambar" => "nullable|file|mimes:jpg,jpeg,png,webp,svg",
            "stok" => "required|integer|min:1",
            "harga_beli" => "required|int|min:1",
            "harga_jual" => "required|int|min:1",
        ]);
        $cekkode_barang = product::where('kode_barang', $stok->kode_barang)
            ->first();


        if ($cekkode_barang) {
            $stok->update([
                'kode_barang' => $request->kode_barang,
                'nama' => $request->nama,
                'warna' => $request->warna,
                'stok' => $request->stok,
                'harga_beli' => $request->harga_beli,
                'harga_jual' => $request->harga_jual,
            ]);
            $nama = str_replace(' ', '_', $request->nama);
            if ($request->hasFile('gambar')) {
                unlink(public_path('/storage/img/' . $stok->gambar));
                $ekstensi1 = $request->file('gambar')->getClientOriginalExtension();
                $gambar = 'gambar-' . $nama . '.' . $ekstensi1;
                $request->file('gambar')->move(public_path('/storage/img/'), $gambar);
                $stok->update([
                    'gambar' => $gambar
                ]);
            }
            Alert::success('Sukses', 'Berhasil Mengubah Data barang');
            return redirect()->route('stok.index');
        } else {
            Alert::error('Gagal', 'Tidak Dapat Mengubah Data barang');
            return redirect()->route('stok.index');
        }
    }


    public function destroy($id)
    {
        $stok = product::findOrFail($id);
        $gambar = public_path('/storage/img/' . $stok->gambar);
        // HAPUS FILE JIKA ADA
        if ($stok->gambar !== null) {
            unlink($gambar);
        }
        // Hapus data dari database
        $stok->delete();
        // Tampilkan notifikasi sukses
        Alert::success('Sukses', 'Berhasil Menghapus Barang');
        return redirect()->back();
    }
}
