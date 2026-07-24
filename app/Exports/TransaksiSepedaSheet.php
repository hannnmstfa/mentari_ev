<?php

namespace App\Exports;

use App\Models\transaksi_jual;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class TransaksiSepedaSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }
    public function title(): string
    {
        return 'Laporan Penjualan Sepeda';
    }

    public function collection()
    {
        $transaksi = transaksi_jual::with('product')
            ->where('status', 'lunas')
            ->whereDate('updated_at', '>=', $this->startDate)
            ->whereDate('updated_at', '<=', $this->endDate)
            ->get()
            ->map(function ($item) {
                return [
                    'Tanggal' => $item->updated_at->format('d M Y'),
                    'Nama Pembeli'=> $item->pembeli->nama_pembeli,
                    'Nama Produk' => $item->product->nama,
                    'Jumlah' => $item->jumlah,
                    'Harga Jual' => $item->product->harga_jual,
                    'Harga Beli' => $item->product->harga_beli,
                    'SubHarga' => $item->jumlah * $item->product->harga_jual,
                    'Diskon' => $item->diskon,
                    'Total Bayar' => $item->subtotal,
                    'Laba' => $item->subtotal - ($item->product->harga_beli * $item->jumlah),
                ];
            });

        $totalLaba = $transaksi->sum('Laba');

        $transaksiArray = $transaksi->toArray();
        $transaksiArray[] = [
            'Tanggal' => '',
            'Nama Pembeli'=> '',
            'Nama Produk' => '',
            'Jumlah' => '',
            'Harga Jual' => '',
            'Harga Beli' => '',
            'SubHarga' => '',
            'Diskon' => '',
            'Total Bayar' => 'Total Laba Sepeda',
            'Laba' => $totalLaba,
        ];

        return collect($transaksiArray);
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Nama Pembeli',
            'Nama Produk',
            'Jumlah',
            'Harga Jual (Rp)',
            'Harga Beli (Rp)',
            'SubHarga (Rp)',
            'Diskon (Rp)',
            'Total Bayar (Rp)',
            'Laba (Rp)',
        ];
    }

    public function map($row): array
    {
        static $index = 0;

        if (isset($row['Total Bayar']) && $row['Total Bayar'] === 'Total Laba Sepeda') {
            return [
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                $row['Total Bayar'],
                number_format($row['Laba']),
            ];
        }

        $index++;
        return [
            $index,
            $row['Tanggal'],
            $row['Nama Pembeli'],
            $row['Nama Produk'],
            $row['Jumlah'],
            number_format($row['Harga Jual']),
            number_format($row['Harga Beli']),
            number_format($row['SubHarga']),
            number_format($row['Diskon']),
            number_format($row['Total Bayar']),
            number_format($row['Laba']),
        ];
    }
    
}