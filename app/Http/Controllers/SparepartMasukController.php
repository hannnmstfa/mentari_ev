<?php

namespace App\Http\Controllers;

use App\Models\barang_masuk_sparepart;
use App\Models\sparepart;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class SparepartMasukController extends Controller
{
    public function index(Request $request)
    {
        // Ambil query pencarian dari request
        $search = $request->input('search');

        // Query data dengan filter pencarian
        $query = barang_masuk_sparepart::with('sparepart');
        if ($search) {
            // Pecah kata kunci pencarian menjadi array
            $keywords = explode(' ', $search);
            $query->whereHas('sparepart', function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->where(function ($q) use ($keyword) {
                        $q->where('kode_sparepart', 'like', '%' . $keyword . '%')
                            ->orWhere('nama_sparepart', 'like', '%' . $keyword . '%');
                    });
                }
            });
        }
        $totalJumlah = $query->sum('jumlah');
        $totalBayar = $query->sum('total_bayar');
        // Paginate hasil query (5 item per halaman)
        $barang_masuk_sparepart = $query->paginate(15)->appends(['search' => $search]);

        // Kirim data ke view
        return view("sparepart.barang_masuk_sparepart.index", compact("barang_masuk_sparepart", "search", "totalBayar", "totalJumlah"));
    }
    public function create()
    {
        return view("sparepart.barang_masuk_sparepart.create");
    }

    public function store(Request $request)
    {

        $request->validate([
            'kode_sparepart' => 'required|string|max:255',
            "nama_sparepart" => "required|string|max:225",
            "gambar_sparepart" => "nullable|file|mimes:jpg,jpeg,png,webp,svg",
            "jumlah" => "required|integer|min:1",
            "harga_beli" => "required|integer|min:1",
        ]);
        if ($request->hasFile("gambar_sparepart")) {
            // PENAMAAN FILE
            $kode_sparepart = str_replace(' ', '_', $request->kode_sparepart);
            $nama_sparepart = str_replace(' ', '_', $request->nama_sparepart);
            $ekstensi1 = $request->file('gambar_sparepart')->getClientOriginalExtension();
            $gambar_sparepart = 'gambar_sparepart-' . $kode_sparepart . '-' . $nama_sparepart .  '.' . $ekstensi1;
            // Simpan file ke direktori
            $request->file('gambar_sparepart')->move(public_path('/storage/img/'), $gambar_sparepart);
        }
        // Cek apakah ada data sparepart dengan kode yang sama
        $barang_masuk_sparepart = sparepart::where("kode_sparepart", $request->kode_sparepart)->first();

        if ($barang_masuk_sparepart) {
            $kode_sparepart_sama = sparepart::where("kode_sparepart", $request->kode_sparepart)->where("kode_sparepart", $request->kode_sparepart)->where("nama_sparepart", $request->nama_sparepart)->first();
            if ($kode_sparepart_sama) {
                $kode_sparepart_sama->stok_sparepart += $request->jumlah;
                $kode_sparepart_sama->save();
                barang_masuk_sparepart::create([
                    'sparepart_id' => $kode_sparepart_sama->id,
                    'nama_sparepart' => $request->nama_sparepart,
                    'gambar_sparepart' => $gambar_sparepart ?? null,
                    'jumlah' => $request->jumlah,
                    'harga_beli' => $request->harga_beli,
                    'total_bayar' => $request->total_bayar,
                ]);
            }
        } else {
            $new_sparepart = sparepart::create([
                'kode_sparepart' => $request->kode_sparepart,
                'nama_sparepart' => $request->nama_sparepart,
                'gambar_sparepart' => $gambar_sparepart ?? null,
                'stok_sparepart' => $request->jumlah,
                'harga_beli_sparepart' => $request->harga_beli,
            ]);

            $totalbyr = $request->jumlah * $request->harga_beli;
            // Store data ke database
            barang_masuk_sparepart::create([
                'sparepart_id' => $new_sparepart->id,
                'nama_sparepart' => $request->nama_sparepart,
                'gambar_sparepart' => $gambar_sparepart ?? null,
                'jumlah' => $request->jumlah,
                'harga_beli' => $request->harga_beli,
                'total_bayar' => $totalbyr,
            ]);
        };
        Alert::success('Berhasil', 'Berhasil Menambahkan Daftar Sparepart');
        return redirect()->route('barang_masuk_sparepart.index');
    }
    public function edit($id)
    {
        $barang_masuk_sparepart = barang_masuk_sparepart::find($id);
        return view('sparepart.barang_masuk_sparepart.edit', compact('barang_masuk_sparepart'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            "kode_sparepart" => "required|string|max:225",
            "nama_sparepart" => "required|string|max:225",
            "gambar_sparepart" => "nullable|file|mimes:jpg,jpeg,png,webp,svg",
            "jumlah" => "required|int|min:1",
            "harga_beli" => "required|int|min:1",


        ]);
        $barang_masuk_sparepart = barang_masuk_sparepart::find($id);
        $sparepart = sparepart::where('kode_sparepart', $request->kode_sparepart)
            ->where('nama_sparepart', $request->nama_sparepart)
            ->first();
        if ($sparepart) {
            $jumlahlama = $barang_masuk_sparepart->jumlah;
            $selisih = $request->jumlah - $jumlahlama;
            $sparepart->stok_sparepart += $selisih;
            $sparepart->harga_beli_sparepart = $request->harga_beli;
            $sparepart->save();

            $totalbyr = $request->jumlah * $request->harga_beli;

            $barang_masuk_sparepart->update([
                'kode_sparepart' => $request->kode_barang,
                'nama_sparepart' => $request->nama_sparepart,
                'jumlah' => $request->jumlah,
                'harga_beli' => $request->harga_beli,
                'total_bayar' => $totalbyr,
            ]);
            $nama_sparepart = str_replace(' ', '_', $request->nama_sparepart);
            if ($request->hasFile('gambar_sparepart')) {
                if($sparepart->gambar_sparepart){
                    unlink(public_path('/storage/img/' . $sparepart->gambar_sparepart));
                }
                $ekstensi1 = $request->file('gambar_sparepart')->getClientOriginalExtension();
                $gambar_sparepart = 'gambar_sparepart-' . $nama_sparepart . '.' . $ekstensi1;
                $request->file('gambar_sparepart')->move(public_path('/storage/img/'), $gambar_sparepart);
                $sparepart->update([
                    'gambar_sparepart' => $gambar_sparepart
                ]);
            }
            Alert::success('Sukses', 'Berhasil Mengubah Data barang');
            return redirect()->route('barang_masuk_sparepart.index');
        } else {
            Alert::error('Gagal', 'Tidak Dapat Mengubah Data barang');
            return redirect()->route('barang_masuk_sparepart.index');
        }
    }

    public function destroy($id)
    {
        $barang_masuk_sparepart = barang_masuk_sparepart::findOrFail($id);
        $sparepart = $barang_masuk_sparepart->sparepart;
        $sparepart->stok_sparepart -= $sparepart->jumlah;
        if ($sparepart->stok_sparepart > 0) {
            $sparepart->stok_sparepart = 0;
        }
        $sparepart->save();
        // Hapus data dari database
        $barang_masuk_sparepart->delete();
        // Tampilkan notifikasi sukses
        Alert::success('Sukses', 'Berhasil Menghapus Spearpart');
        return redirect()->back();
    }
}
