<?php

namespace App\Exports;

use App\Models\Pemasukan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class PemasukanExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;
    protected $search;

    public function __construct($startDate = null, $endDate = null, $search = null)
    {
        $this->startDate = $startDate ? Carbon::parse($startDate)->startOfDay() : null;
        $this->endDate = $endDate ? Carbon::parse($endDate)->endOfDay() : null;
        $this->search = $search;
    }

    public function collection()
    {
        $query = Pemasukan::with(['transaksi_jual.product', 'transaksi_jual.pembeli']);

        if ($this->search) {
            $query->whereHas('transaksi_jual.pembeli', function ($q) {
                $q->where('nama_pembeli', 'like', '%' . $this->search . '%')
                    ->orWhere('no_pembelian', 'like', '%' . $this->search . '%');
            })->orWhereHas('transaksi_jual.product', function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('updated_at', [$this->startDate, $this->endDate]);
        } else {
            if ($this->startDate) {
                $query->where('updated_at', '>=', $this->startDate);
            }
            if ($this->endDate) {
                $query->where('updated_at', '<=', $this->endDate);
            }
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'No Pembelian',
            'Nama Pembeli',
            'Produk',
            'Jumlah Produk',
            'Total Harga',
            'Total Bayar',
            'Metode Bayar',
            'Status'
        ];
    }

    public function map($pemasukan): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            Carbon::parse($pemasukan->updated_at)->isoFormat('dddd, DD MMMM YYYY'),
            $pemasukan->transaksi_jual->pembeli->no_pembelian,
            $pemasukan->transaksi_jual->pembeli->nama_pembeli,
            $pemasukan->transaksi_jual->product->nama,
            $pemasukan->transaksi_jual->jumlah,
            'Rp ' . number_format($pemasukan->transaksi_jual->subtotal, 0, ',', '.'),
            'Rp ' . number_format($pemasukan->jumlah, 0, ',', '.'),
            $pemasukan->transaksi_jual->metode_pembayaran,
            ucfirst($pemasukan->transaksi_jual->status)
        ];
    }
}