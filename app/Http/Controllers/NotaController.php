<?php

namespace App\Http\Controllers;

use App\Models\customer_service;
use App\Models\pemasukan_service;
use App\Models\pembeli;
use App\Models\transaksi_jual;
use App\Models\transaksi_service;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class NotaController extends Controller
{
    // Generate nota untuk pembelian
    public function generateNotaPembelian($no_pembelian)
    {
        $pembeli = Pembeli::withTrashed()->where('no_pembelian', $no_pembelian)->first();
        if (!$pembeli) {
            abort(404, "Data pembelian tidak ditemukan");
        }

        // Ambil transaksi terkait dengan pembeli
        $transaksi = transaksi_jual::with('transaksi_jual_items.product')->where('pembeli_id', $pembeli->id)->first();

        // Pastikan ada transaksi
        if (!$transaksi) {
            abort(404, "Transaksi tidak ditemukan");
        }

        // Ambil metode pembayaran pertama (opsional)
        $metodePembayaran = $transaksi->first()?->metode_pembayaran ?? '-';

        // Generate PDF dari view nota.pdf
        $pdf = Pdf::loadView('nota.nota_pembelian', compact('pembeli', 'transaksi', 'metodePembayaran'))
            ->setPaper([0, 0, 595.28, 935.43], 'portrait');
        return $pdf->stream('nota-penjualan.pdf');
    }

    // Generate nota untuk service
    // Generate nota untuk service
    public function generateNotaService($no_service)
    {
        $customer_service = customer_service::where('no_service', $no_service)->first();
        if (!$customer_service) {
            abort(404, "Data service tidak ditemukan");
        }

        // Ambil semua pemasukan_service (termasuk yang transaksi_service_id null)
        $pemasukan_services = pemasukan_service::where('customer_service_id', $customer_service->id)
            ->with(['transaksi_service', 'customer_service'])
            ->get();

        // Kirim pemasukan_services ke view
        $pdf = Pdf::loadView('nota.nota_service', compact('customer_service', 'pemasukan_services'))
            ->setPaper([0, 0, 595.28, 935.43], 'portrait');

        return $pdf->stream('nota-service.pdf');
    }
}
