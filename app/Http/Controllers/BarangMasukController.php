<?php

namespace App\Http\Controllers;

use App\Models\barang_masuk;
use App\Models\product;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
       public function index(Request $request)
    {
        // Ambil query pencarian dari request
        $search = $request->input('search');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Query data dengan filter pencarian
        $query = barang_masuk::with('product');

        if ($search) {
            // Pecah kata kunci pencarian menjadi array
            $keywords = explode(' ', $search);

            $query->whereHas('product', function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->where(function ($q) use ($keyword) {
                        $q->where('kode_barang', 'like', '%' . $keyword . '%')
                            ->orWhere('nama', 'like', '%' . $keyword . '%')
                            ->orWhere('warna', 'like', '%' . $keyword . '%');
                    });
                }
            });
        }

        // Filter berdasarkan rentang tanggal jika ada
        if ($startDate && $endDate) {
            $query->whereBetween(DB::raw('DATE(updated_at)'), [$startDate, $endDate]);
        } else {
            if ($startDate) {
                $query->whereDate('updated_at', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('updated_at', '<=', $endDate);
            }
        }

        // Hitung total
        $totalJumlah = $query->sum('jumlah');
        $totalBayar = $query->sum('total_bayar');

        // Paginate hasil query
        $barang_masuk = $query->paginate(15)->appends([
            'search' => $search,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);

        return view("barang_masuk.index", compact("barang_masuk", "search", "totalJumlah", "totalBayar", "startDate", "endDate"));
    }
    public function create()
    {

        return view("barang_masuk.create");
    }
    public function store(Request $request)
    {

        $request->validate([
            'kode_barang' => 'required|string|max:255',
            "nama" => "required|string|max:225",
            "warna" => "required|string|max:225",
            "gambar" => "nullable|file|mimes:jpg,jpeg,png,webp,svg",
            "jumlah" => "required|integer|min:1",
            "harga_beli" => "required|integer|min:1",


        ]);
        if ($request->hasFile("gambar")) {
            // PENAMAAN FILE
            $nama = str_replace(' ', '_', $request->nama);
            $warna = str_replace(' ', '_', $request->warna);
            $ekstensi1 = $request->file('gambar')->getClientOriginalExtension();
            $gambar = 'gambar-' . $nama . '-' . $warna . '.' . $ekstensi1;
            // Simpan file ke direktori
            $request->file('gambar')->move(public_path('/storage/img/'), $gambar);
        }
        // Cek apakah ada data product dengan kode yang sama
        $product = product::where("kode_barang", $request->kode_barang)->first();
        $totalbyr = $request->jumlah * $request->harga_beli;
        if ($product) {
            $kode_barang_sama = product::where("kode_barang", $request->kode_barang)->where("nama", $request->nama)->where("warna", $request->warna)->first();
            if ($kode_barang_sama) {
                $kode_barang_sama->stok += $request->jumlah;

                $kode_barang_sama->save();
                barang_masuk::create([
                    'product_id' => $kode_barang_sama->id,
                    'nama' => $request->nama,
                    'warna' => $request->warna,
                    'gambar' => $gambar ?? null,
                    'jumlah' => $request->jumlah,
                    'harga_beli' => $request->harga_beli,
                    'total_bayar' => $totalbyr,
                ]);
            }
        } else {
            $new_product = product::create([
                'kode_barang' => $request->kode_barang,
                'nama' => $request->nama,
                'warna' => $request->warna,
                'gambar' => $gambar ?? null,
                'stok' => $request->jumlah,
                'harga_beli' => $request->harga_beli,
            ]);



            $totalbyr = $request->jumlah * $request->harga_beli;
            // Store data ke database
            barang_masuk::create([
                'product_id' => $new_product->id,
                'nama' => $request->nama,
                'warna' => $request->warna,
                'gambar' => $gambar ?? null,
                'jumlah' => $request->jumlah,
                'harga_beli' => $request->harga_beli,
                'total_bayar' => $totalbyr,
            ]);
        };
        Alert::success('Berhasil', 'Berhasil Menambahkan Daftar Barang');
        return redirect()->route('barang_masuk.index');
    }

    public function edit($id)
    {

        $barang_masuk = barang_masuk::find($id);

        return view('barang_masuk.edit', compact('barang_masuk'));
    }
    public function update(Request $request, $id)
{
    $request->validate([
        "kode_barang" => "required|string|max:225",
        "nama" => "required|string|max:225", 
        "warna" => "required|string|max:225",
        "gambar" => "nullable|file|mimes:jpg,jpeg,png,webp,svg",
        "jumlah" => "required|int|min:1",
        "harga_beli" => "required|int|min:1",
    ]);

    $barang_masuk = barang_masuk::findOrFail($id);
    $product = product::find($barang_masuk->product_id);

    if (!$product) {
        Alert::error('Gagal', 'Produk terkait tidak ditemukan');
        return redirect()->route('barang_masuk.index');
    }

    // Handle image upload
    $gambar = $product->gambar;
    if ($request->hasFile('gambar')) {
        // Delete old image if exists
        if ($product->gambar !== null && file_exists(public_path('/storage/img/' . $product->gambar))) {
            unlink(public_path('/storage/img/' . $product->gambar));
        }
        
        $nama = str_replace(' ', '_', $request->nama);
        $warna = str_replace(' ', '_', $request->warna);
        $ekstensi1 = $request->file('gambar')->getClientOriginalExtension();
        $gambar = 'gambar-' . $nama . '-' . $warna . '.' . $ekstensi1;
        $request->file('gambar')->move(public_path('/storage/img/'), $gambar);
    }

    // Update product data - stok diupdate sesuai jumlah baru
    $product->update([
        'kode_barang' => $request->kode_barang,
        'nama' => $request->nama,
        'warna' => $request->warna,
        'gambar' => $gambar,
        'stok' => $request->jumlah, // Langsung update stok sesuai input jumlah
        'harga_beli' => $request->harga_beli,
    ]);

    // Update barang_masuk data
    $totalbyr = $request->jumlah * $request->harga_beli;
    $barang_masuk->update([
        'nama' => $request->nama,
        'warna' => $request->warna,
        'gambar' => $gambar,
        'jumlah' => $request->jumlah,
        'harga_beli' => $request->harga_beli,
        'total_bayar' => $totalbyr,
    ]);

    Alert::success('Sukses', 'Berhasil Mengubah Data barang');
    return redirect()->route('barang_masuk.index');
}


    public function destroy($id)
    {
        $barang_masuk = barang_masuk::findOrFail($id);
        // Hapus data dari database
        $barang_masuk->delete();
        // Tampilkan notifikasi sukses
        Alert::success('Sukses', 'Berhasil Menghapus Barang');
        return redirect()->back();
    }
}
