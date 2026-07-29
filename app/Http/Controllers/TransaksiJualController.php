<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\pembeli;
use App\Models\product;
use App\Models\tagihan;
use App\Models\transaksi_jual;
use App\Models\TransaksiJualItem;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class TransaksiJualController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        return to_route('transaksi_jual.create');

        // $transaksi_jual = transaksi_jual::orderByDesc('created_at')->get();

        // // Kirim data ke view
        // return view("transaksi_jual.index", compact("transaksi_jual"));
    }

    // Show the form for creating a new resource
    public function create()
    {
        $products = Product::orderBy('kode_barang', 'asc')->get();


        return view('transaksi_jual.create', compact('products'));
    }



    // Store a newly created resource in storage
    public function store(Request $request)
    {
        // Validasi data input
        $request->validate([
            "nama_pembeli" => "required|string|max:225",
            "alamat" => "required|string|max:225",
            "noHP" => 'required|string|regex:/^[0-9]+$/|min:7|max:15',
            "tanggal_kirim" => "required|date",
            "kode_barang" => "required|array",
            "kode_barang.*" => "required|string|max:225",
            "jumlah" => "required|array",
            "jumlah.*" => "required|integer|min:1",
            "harga_jual" => "required|array",
            "harga_jual.*" => "required|integer|min:1",
            "diskon" => "nullable|array",
            "diskon.*" => "nullable|integer|min:0", // Diskon adalah nilai potongan harga langsung
            "metode_pembayaran" => "required|string|in:tunai,kredit", // Pastikan metode pembayaran valid
            "status" => "required|string|in:lunas,belum_lunas", // Pastikan status valid
            "total_dibayar" => "required|numeric|min:0", // Validasi total dibayar
        ], [
            'noHP.*' => 'No HP tidak sesuai',
            'kode_barang.*' => 'Silahkan pilih produk terlebih dahulu',
            'harga_jual.*' => 'Harga jual tidak ditemukan',
            'jumlah.*' => 'Jumlah tidak ditemukan',
        ]);

        // Cek apakah total_dibayar sesuai dengan status
        $total_harga = 0;
        foreach ($request->kode_barang as $index => $kode_barang) {
            $product = Product::where('kode_barang', $kode_barang)->first();
            if (!$product) {
                Alert::error('Gagal', "Barang dengan kode $kode_barang tidak ditemukan.");
                return back()->withInput();
            }

            // Validasi diskon tidak melebihi harga jual
            $diskon = $request->diskon[$index] ?? 0;
            $max_diskon = $request->harga_jual[$index] * $request->jumlah[$index]; // Maksimal diskon total per item

            if ($diskon > $max_diskon) {
                Alert::error('Gagal', "Diskon untuk barang $kode_barang tidak boleh melebihi " . number_format($max_diskon, 2));
                return back()->withInput();
            }
            // Hitung subtotal setelah diskon
            $subtotal = (($request->harga_jual[$index] * $request->jumlah[$index]) - ($request->diskon[$index] ?? 0));
            $total_harga += $subtotal;
        }
        // Bulatkan ke 2 desimal
        $total_harga = round($total_harga, 2);
        $total_dibayar = round($request->total_dibayar, 2);
        // Validasi total_dibayar sesuai status
        if ($request->status === 'lunas') {
            if (abs($total_dibayar - $total_harga) > 0.01) { // Toleransi 0.01 untuk floating point
                Alert::error('Gagal', 'Total dibayar harus sama dengan total harga untuk status Lunas.');
                return back()->withInput();
            }
        } else {
            if ($request->total_dibayar >= $total_harga) {
                Alert::error('Gagal', 'Total dibayar tidak boleh melebihi total harga untuk status Belum Lunas.');
                return back()->withInput();
            }
        }
        // Cegah duplikasi transaksi yang sama berdasarkan nama_pembeli, noHP, tanggal_kirim dan total_dibayar
        $cek_pembeli = Pembeli::where('nama_pembeli', $request->nama_pembeli)
            ->where('noHP', $request->noHP)
            ->whereDate('tanggal_kirim', $request->tanggal_kirim)
            ->where('total_dibayar', $request->total_dibayar)
            ->latest()
            ->first();

        if ($cek_pembeli) {
            // Tambahan opsional: bisa cek apakah transaksi dengan pembeli_id ini sudah dibuat hari ini
            $cek_transaksi = transaksi_jual::where('pembeli_id', $cek_pembeli->id)
                ->where('created_at', '>=', now()->subSeconds(30))
                ->exists();

            if ($cek_transaksi) {
                Alert::warning('Peringatan', 'Transaksi ini sudah pernah disimpan.');
                return redirect()->route('transaksi_jual.index');
            }
        }
        // Pembuatan No Pembelian
        $data_terakhir = Pembeli::withTrashed()->orderBy('no_pembelian', 'desc')->first();
        if ($data_terakhir) {
            $data_terakhir = (int) $data_terakhir->no_pembelian;
        } else {
            $data_terakhir = 0;
        }
        $no_baru = $data_terakhir + 1;
        $no_baru = str_pad($no_baru, 4, '0', STR_PAD_LEFT);

        $total_harga = 0;
        // Simpan data pembeli
        $pembeli = Pembeli::create([
            'no_pembelian' => $no_baru,
            'nama_pembeli' => $request->nama_pembeli,
            'alamat' => $request->alamat,
            'noHP' => $request->noHP,
            'total_dibayar' => $request->total_dibayar, // Gunakan total_dibayar dari request
            'tanggal_kirim' => $request->tanggal_kirim,
        ]);

        $transaksi_jual = transaksi_jual::create([
            'product_id' => $product->id,
            'pembeli_id' => $pembeli->id,
            'metode_pembayaran' => $request->metode_pembayaran,
            'status' => $request->status,
        ]);

        // Looping setiap barang yang dibeli
        foreach ($request->kode_barang as $index => $kode_barang) {
            $product = Product::where('kode_barang', $kode_barang)->first();

            // Validasi stok
            if ($product->stok < $request->jumlah[$index]) {
                Alert::error('Gagal', "Stok tidak cukup untuk barang $kode_barang");
                return back()->withInput();
            }

            // Validasi diskon tidak melebihi harga jual
            $diskon = $request->diskon[$index] ?? 0;
            if ($diskon > $request->harga_jual[$index]) {
                Alert::error('Gagal', "Diskon untuk barang $kode_barang tidak boleh melebihi harga jual.");
                return back()->withInput();
            }

            // Hitung subtotal setelah diskon
            $subtotal = ($request->harga_jual[$index] * $request->jumlah[$index]) - $diskon;

            TransaksiJualItem::create([
                'transaksi_jual_id' => $transaksi_jual->id,
                'product_id' => $product->id,
                'jumlah' => $request->jumlah[$index],
                'harga' => $request->harga_jual[$index],
                'diskon' => $request->diskon[$index],
                'subtotal' => $subtotal,
            ]);
            $total_harga += $subtotal;

            // Kurangi stok produk setelah penjualan
            $product->stok -= $request->jumlah[$index];
            $product->save();
        }
        $transaksi_jual->total_harga = $total_harga;
        $transaksi_jual->save();
        if ($request->status == 'lunas') {
            Pemasukan::create([
                'transaksi_jual_id' => $transaksi_jual->id,
                'jumlah' => $total_harga,
            ]);
        } else {
            Pemasukan::create([
                'transaksi_jual_id' => $transaksi_jual->id,
                'jumlah' => $request->total_dibayar,
            ]);
            $tagihan = $total_harga - $request->total_dibayar;
            tagihan::create([
                'transaksi_jual_id' => $transaksi_jual->id,
                'status'=> 'belum lunas',
                'tagihan'=> $tagihan,
            ]);
        }

        // Setelah transaksi berhasil disimpan
        Alert::success('Sukses', 'Berhasil menambah transaksi penjualan barang');

        // Redirect ke halaman cetak dengan no_pembelian dan URL nota
        return redirect()->route('nota.cetak.pembelian', ['no_pembelian' => $no_baru]);
    }

    public function destroy($id)
    {
        $transaksi_jual = transaksi_jual::findOrFail($id);
        $product = product::where('id', $transaksi_jual->product_id)->first();
        // dd($product);
        $product->stok += $transaksi_jual->jumlah;
        $product->save();
        // Hapus data terkait
        Pemasukan::where('transaksi_jual_id', $transaksi_jual->id)->delete();
        Tagihan::where('transaksi_jual_id', $transaksi_jual->id)->delete();
        Pembeli::where('id', $transaksi_jual->pembeli_id)->delete();

        $transaksi_jual->delete();
        Alert::success('Sukses', 'Berhasil Menghapus');
        return redirect()->route('transaksi_jual.index');
    }
}