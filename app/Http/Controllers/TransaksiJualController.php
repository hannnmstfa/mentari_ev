<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\pembeli;
use App\Models\product;
use App\Models\tagihan;
use App\Models\transaksi_jual;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class TransaksiJualController extends Controller
{
    // Display a listing of the resource
    public function index(Request $request)
    {
        // Ambil query pencarian dari request
        $search = $request->input('search');

        // Query data dengan filter pencarian
        $query = transaksi_jual::with('product');
        if ($search) {
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('warna', 'like', '%' . $search . '%');
            });
        }

        // Paginate hasil query (5 item per halaman)
        $transaksi_jual = $query->paginate(15)->appends(['search' => $search]);

        // Kirim data ke view
        return view("transaksi_jual.index", compact("transaksi_jual", "search"));
    }

    // Show the form for creating a new resource
    public function create()
    {
        $products = Product::all();


        return view('transaksi_jual.create', compact('products'));
    }




    public function search_modal(Request $request)
    {
        $query = $request->get('query');

        if (empty($query)) {
            // Kirimkan data default jika query kosong
            $products = Product::take(10)->get();

            return response()->json($products->map(function ($product) {
                return [
                    'kode_barang' => $product->kode_barang,
                    'nama' => $product->nama,
                    'warna' => $product->warna,
                    'stok' => $product->stok,
                    'harga_jual' => $product->harga_jual,
                ];
            }));
        }

        // Lakukan pencarian jika query tidak kosong
        $products = Product::where('nama', 'LIKE', '%' . $query . '%')
            ->orWhere('warna', 'LIKE', '%' . $query . '%')
            ->get();

        return response()->json($products->map(function ($product) {
            return [
                'kode_barang' => $product->kode_barang,
                'nama' => $product->nama,
                'warna' => $product->warna,
                'stok' => $product->stok,
                'harga_jual' => $product->harga_jual,
            ];
        }));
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
        ]);

        // Cek apakah total_dibayar sesuai dengan status
        $total_harga = 0;
        foreach ($request->kode_barang as $index => $kode_barang) {
            $product = Product::where('kode_barang', $kode_barang)->first();
            if (!$product) {
                Alert::error('Gagal', "Barang dengan kode $kode_barang tidak ditemukan.");
                return redirect()->route('transaksi_jual.create');
            }

            // Validasi diskon tidak melebihi harga jual
            $diskon = $request->diskon[$index] ?? 0;
            $max_diskon = $request->harga_jual[$index] * $request->jumlah[$index]; // Maksimal diskon total per item

            if ($diskon > $max_diskon) {
                Alert::error('Gagal', "Diskon untuk barang $kode_barang tidak boleh melebihi " . number_format($max_diskon, 2));
                return redirect()->route('transaksi_jual.create');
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
                return redirect()->back();
            }
        } else {
            if ($request->total_dibayar >= $total_harga) {
                Alert::error('Gagal', 'Total dibayar tidak boleh melebihi total harga untuk status Belum Lunas.');
                return redirect()->back();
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
        $data_terakhir = Pembeli::orderBy('no_pembelian', 'desc')->first();
        if ($data_terakhir) {
            $data_terakhir = (int) $data_terakhir->no_pembelian;
        }else{
            $data_terakhir = 0;
        }
        $no_baru = $data_terakhir + 1;
        $no_baru = str_pad($no_baru, 4,'0', STR_PAD_LEFT);

        // Simpan data pembeli
        $pembeli = Pembeli::create([
            'no_pembelian' => $no_baru,
            'nama_pembeli' => $request->nama_pembeli,
            'alamat' => $request->alamat,
            'noHP' => $request->noHP,
            'total_dibayar' => $request->total_dibayar, // Gunakan total_dibayar dari request
            'tanggal_kirim' => $request->tanggal_kirim,
        ]);

        // Looping setiap barang yang dibeli
        foreach ($request->kode_barang as $index => $kode_barang) {
            $product = Product::where('kode_barang', $kode_barang)->first();

            // Validasi stok
            if ($product->stok < $request->jumlah[$index]) {
                Alert::error('Gagal', "Stok tidak cukup untuk barang $kode_barang");
                return redirect()->route('transaksi_jual.create');
            }

            // Validasi diskon tidak melebihi harga jual
            $diskon = $request->diskon[$index] ?? 0;
            if ($diskon > $request->harga_jual[$index]) {
                Alert::error('Gagal', "Diskon untuk barang $kode_barang tidak boleh melebihi harga jual.");
                return redirect()->route('transaksi_jual.create');
            }

            // Hitung subtotal setelah diskon
            $subtotal = ($request->harga_jual[$index] * $request->jumlah[$index]) - $diskon;

            // Simpan data transaksi penjualan
            $transaksi_jual = transaksi_jual::create([
                'product_id' => $product->id,
                'pembeli_id' => $pembeli->id,
                'harga_jual' => $request->harga_jual[$index],
                'jumlah' => $request->jumlah[$index],
                'diskon' => $diskon, // Diskon sebagai nilai potongan harga langsung
                'subtotal' => $subtotal,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status' => $request->status,
            ]);

            // Jika status lunas, catat sebagai pemasukan
            if ($transaksi_jual->status === 'lunas') {
                Pemasukan::create([
                    'transaksi_jual_id' => $transaksi_jual->id,
                    'jumlah' => $subtotal,
                ]);
            }

            // Jika status belum_lunas, simpan ke tabel tagihan
            if ($request->status === 'belum_lunas') {
                // Hitung alokasi pembayaran berdasarkan proporsi subtotal terhadap total_harga
                $alokasi_dibayar = ($subtotal / $total_harga) * $request->total_dibayar;
                $sisa_tagihan = $subtotal - $alokasi_dibayar;

                // Catat alokasi pembayaran awal sebagai pemasukan
                Pemasukan::create([
                    'transaksi_jual_id' => $transaksi_jual->id,
                    'jumlah' => $alokasi_dibayar,
                ]);

                // Simpan sisa tagihan
                tagihan::create([
                    'transaksi_jual_id' => $transaksi_jual->id,
                    'status' => 'belum_lunas',
                    'tagihan' => $sisa_tagihan,
                ]);
            }

            // Kurangi stok produk setelah penjualan
            $product->stok -= $request->jumlah[$index];
            $product->save();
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