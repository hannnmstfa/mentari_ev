<?php

namespace App\Http\Controllers;

use App\Models\customer_service;
use App\Models\CustomerService;
use App\Models\pembeli;
use Illuminate\Http\Request;

class CetakController extends Controller
{
    // Cetak untuk pembelian
    public function cetakPembelian($no_pembelian)
    {
        $pembeli = Pembeli::withTrashed()->where('no_pembelian', $no_pembelian)->first();
        // dd($pembeli);
        if (!$pembeli) {
            return abort(404, "Data pembelian tidak ditemukan");
        }

        // URL untuk generate PDF
        $notaUrl = route('nota.pdf.pembelian', ['no_pembelian' => $no_pembelian]);

        // Tampilkan halaman cetak dengan data pembeli
        return view('nota.cetak', compact('pembeli', 'notaUrl'));
    }

    // Cetak untuk service
    public function cetakService($no_service)
    {
        $customer_service = customer_service::where('no_service', $no_service)->first();
        if (!$customer_service) {
            return abort(404, "Data service tidak ditemukan");
        }

        // URL untuk generate PDF
        $notaUrl = route('nota.pdf.service', ['no_service' => $no_service]);

        // Tampilkan halaman cetak dengan data service
        return view('nota.cetak', compact('customer_service', 'notaUrl'));
    }
}
