<?php

namespace App\Http\Controllers;

use App\Models\customer_service;
use App\Models\pemasukan_service;
use App\Models\sparepart;
use App\Models\transaksi_service;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class TransaksiServiceController extends Controller
{
    public function create()
    {
        $sparepart = sparepart::all();
        return view('transaksi_service.create', compact('sparepart'));
    }

    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            "nama_customer" => "required|string|max:225",
            "alamat" => "required|string|max:225",
            "noHP" => 'required|string|regex:/^[0-9]+$/|min:7|max:15',
            "keterangan" => "required|string|max:225",
            "kode_sparepart" => "nullable|array",
            "kode_sparepart.*" => "nullable|string|max:225",
            "jumlah" => "nullable|array",
            "jumlah.*" => "nullable|integer|min:1",
            "harga_jual_sparepart" => "nullable|array",
            "harga_jual_sparepart.*" => "nullable|integer|min:1",
            "diskon" => "nullable|array",
            "diskon.*" => "nullable|integer|min:0",
            "metode_pembayaran" => "nullable|string",
            "biaya_service" => "required|numeric|min:0", // Validasi untuk biaya service
            "total_dibayar" => "nullable|numeric|min:0", // Total manual
        ]);

        // Initialize total_dibayar with biaya_service
        $total_dibayar = $request->biaya_service ?? 0;

        // Pembuatan No Service
        $data_terakhir = customer_service::orderBy('no_service', 'desc')->first();
        if($data_terakhir){
            $data_terakhir = (int) $data_terakhir->no_service;
        }else{
            $data_terakhir = 0;
        }
        $no_service = $data_terakhir + 1;
        $no_service = str_pad($no_service,4,'0', STR_PAD_LEFT);
        // Save customer_service data
        $customer_service = customer_service::create([
            'no_service' => $no_service,
            'nama_customer' => $request->nama_customer,
            'alamat' => $request->alamat,
            'noHP' => $request->noHP,
            'keterangan' => $request->keterangan,
            'total_dibayar' => $total_dibayar, // Initial value is biaya_service
        ]);

        // Check if spareparts are selected
        if (!empty($request->kode_sparepart)) {
            foreach ($request->kode_sparepart as $index => $kode_sparepart) {
                $sparepart = sparepart::where('kode_sparepart', $kode_sparepart)->first();

                if (!$sparepart) {
                    Alert::error('Gagal', "Sparepart dengan kode $kode_sparepart tidak ditemukan.");
                    return redirect()->route('pemasukan_service.create');
                }

                if ($sparepart->stok_sparepart < $request->jumlah[$index]) {
                    Alert::error('Gagal', "Stok tidak cukup untuk sparepart $kode_sparepart");
                    return redirect()->route('pemasukan_service.create');
                }

                // Calculate subtotal after discount
                $diskon = $request->diskon[$index] ?? 0;
                $maxDiskon = $request->harga_jual_sparepart[$index] * $request->jumlah[$index];

                // Pastikan diskon tidak melebihi harga total
                if ($diskon > $maxDiskon) {
                    $diskon = $maxDiskon;
                }

                $subtotal = ($request->harga_jual_sparepart[$index] * $request->jumlah[$index]) - $diskon;

                // Save transaksi_service data
                $transaksi_service = transaksi_service::create([
                    'sparepart_id' => $sparepart->id,
                    'customer_service_id' => $customer_service->id,
                    'harga_jual_sparepart' => $request->harga_jual_sparepart[$index],
                    'jumlah' => $request->jumlah[$index],
                    'diskon' => $diskon,
                    'subtotal' => $subtotal,
                    'biaya_service' => $request->biaya_service,
                    'metode_pembayaran' => $request->metode_pembayaran,
                ]);

                // Save data into pemasukan_service with transaksi_service_id
                pemasukan_service::create([
                    'customer_service_id' => $customer_service->id,
                    'transaksi_service_id' => $transaksi_service->id,
                ]);

                // Add subtotal to total_dibayar
                $total_dibayar += $subtotal;

                // Reduce sparepart stock
                $sparepart->stok_sparepart -= $request->jumlah[$index];
                $sparepart->save();
            }
        } else {
            // If no spareparts are selected, save only customer_service_id into pemasukan_service
            pemasukan_service::create([
                'customer_service_id' => $customer_service->id,
                'transaksi_service_id' => null, // Set transaksi_service_id to null
            ]);
        }

        // Update total_dibayar in customer_service
        $customer_service->update(['total_dibayar' => $total_dibayar]);

        // Show success notification
        Alert::success('Sukses', 'Berhasil menambahkan transaksi service');
        return redirect()->route('transaksi_service.create');
    }
 
}