<?php

namespace App\Http\Controllers;

use App\Models\sparepart;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\DB;

class SparepartController extends Controller
{
    public function index(Request $request)
    {
        // Ambil query pencarian dari request
        $search = $request->input('search');

        // Query data dengan filter pencarian
        $query = sparepart::query();
        if ($search) {
            $query->where('kode_sparepart', 'like', '%' . $search . '%')
                ->orWhere('nama_sparepart', 'like', '%' . $search . '%');
        }

    // Hitung total stok berdasarkan query yang sudah difilter
        $totalStok = $query->sum('stok_sparepart');
            // Hitung total nilai stok (stok x harga_beli)
       $totalNilai = $query->sum(DB::raw('stok_sparepart * harga_beli_sparepart'));
        // Kirim data ke view
        // Paginate hasil query (5 item per halaman)
        $sparepart = $query->paginate(15)->appends(['search' => $search]);
        return view("sparepart.stok_sparepart.index", compact("sparepart", "search","totalStok","totalNilai"));
    }
    public function edit($id)
    {

        $sparepart = sparepart::find($id);

        return view('sparepart.stok_sparepart.edit', compact('sparepart',));
    }

    public function update(Request $request, $id)
    {

        $sparepart = sparepart::find($id);
        $request->validate([
            "kode_sparepart" => "required|string|max:225",
            "nama_sparepart" => "required|string|max:225",
            "gambar_sparepart" => "nullable|file|mimes:jpg,jpeg,png,webp,svg",
            "stok_sparepart" => "required|integer|min:1",
            "harga_beli_sparepart" => "required|int|min:1",
            "harga_jual_sparepart" => "required|int|min:1",
        ]);
        $cekkode_sparepart = sparepart::where('kode_sparepart', $sparepart->kode_sparepart)->first();
        if ($cekkode_sparepart) {
            $sparepart->update([
                'kode_sparepart' => $request->kode_sparepart,
                'nama_sparepart' => $request->nama_sparepart,
                'stok_sparepart' => $request->stok_sparepart,
                'harga_beli_sparepart' => $request->harga_beli_sparepart,
                'harga_jual_sparepart' => $request->harga_jual_sparepart,
            ]);
            $nama_sparepart = str_replace(' ', '_', $request->nama_sparepart);
            if ($request->hasFile('gambar_sparepart')) {
                unlink(public_path('/storage/img/' . $sparepart->gambar_sparepart));
                $ekstensi1 = $request->file('gambar_sparepart')->getClientOriginalExtension();
                $gambar_sparepart = 'gambar_sparepart-' . $nama_sparepart . '.' . $ekstensi1;
                $request->file('gambar_sparepart')->move(public_path('/storage/img/'), $gambar_sparepart);
                $sparepart->update([
                    'gambar_sparepart' => $gambar_sparepart
                ]);
            }
            Alert::success('Sukses', 'Berhasil Mengubah Data barang');
            return redirect()->route('stok_sparepart.index');
        } else {
            Alert::error('Gagal', 'Tidak Dapat Mengubah Data barang');
            return redirect()->route('stok_sparepart.index');
        }
    }
        public function destroy($id)
    {
        $sparepart = sparepart::findOrFail($id);
        $gambar_sparepart = public_path('/storage/img/' . $sparepart->gambar_sparepart);
        // HAPUS FILE JIKA ADA
        if ($sparepart->gambar_sparepart !== null) {
            unlink($gambar_sparepart);
        }
        // Hapus data dari database
        $sparepart->delete();
        // Tampilkan notifikasi sukses
        Alert::success('Sukses', 'Berhasil Menghapus sparepart');
        return redirect()->back();
    }
}
