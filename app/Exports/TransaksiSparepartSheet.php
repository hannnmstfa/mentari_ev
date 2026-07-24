<?php

namespace App\Exports;

use App\Models\pemasukan_service;
use App\Models\transaksi_service;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class TransaksiSparepartSheet implements FromCollection, WithHeadings, WithTitle, WithMapping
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
        return 'Laporan Penjualan Sparepart & Service';
    }

    public function collection()
    {
        // Transaksi Service dengan Sparepart
        $transaksi_service = transaksi_service::with(['sparepart', 'customer_service'])
            ->whereDate('updated_at', '>=', $this->startDate)
            ->whereDate('updated_at', '<=', $this->endDate)
            ->get()
            ->map(function ($item) {
                $hargaBeli = $item->sparepart->harga_beli_sparepart ?? 0;
                return [
                    'Tanggal' => $item->updated_at->format('d M Y'),
                    'No Service' => $item->customer_service->no_service,
                    'Nama Customer' => $item->customer_service->nama_customer,
                    'Sparepart' => $item->sparepart->nama_sparepart ?? '-',
                    'Jumlah' => $item->jumlah,
                    'Harga Jual' => $item->sparepart->harga_jual_sparepart ?? 0,
                    'Harga Beli' => $hargaBeli,
                    'SubHarga' => $item->subtotal,
                    'Diskon' => $item->diskon,
                    'Biaya Service' => $item->biaya_service,
                    'Total Bayar' => $item->subtotal + $item->biaya_service,
                    'Laba' => ($item->subtotal + $item->biaya_service) - ($hargaBeli * $item->jumlah),
                    'is_sparepart' => true
                ];
            });

        // Transaksi Service TANPA Sparepart (Service Only)
        $service_only = pemasukan_service::with('customer_service')
            ->whereNull('transaksi_service_id')
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)
            ->get()
            ->map(function ($item) {
                return [
                    'Tanggal' => $item->created_at->format('d M Y'),
                    'No Service' => $item->customer_service->no_service,
                    'Nama Customer' => $item->customer_service->nama_customer,
                    'Sparepart' => '-',
                    'Jumlah' => '-',
                    'Harga Jual' => '-',
                    'Harga Beli' => '-',
                    'SubHarga' => '-',
                    'Diskon' => '-',
                    'Biaya Service' => $item->customer_service->total_dibayar,
                    'Total Bayar' => $item->customer_service->total_dibayar,
                    'Laba' => $item->customer_service->total_dibayar,
                    'is_sparepart' => false
                ];
            });

        $all_services = $transaksi_service->merge($service_only);

        $totalLaba = $all_services->sum('Laba');

        $servicesArray = $all_services->toArray();
        $servicesArray[] = [
            'Tanggal' => '',
            'No Service' => '',
            'Nama Customer' => '',
            'Sparepart' => '',
            'Jumlah' => '',
            'Harga Jual' => '',
            'Harga Beli' => '',
            'SubHarga' => '',
            'Diskon' => '',
            'Biaya Service' => '',
            'Total Bayar' => 'Total Laba Service',
            'Laba' => $totalLaba,
            'is_sparepart' => ''
        ];

        return collect($servicesArray);
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'No Service',
            'Nama Customer',
            'Sparepart',
            'Jumlah',
            'Harga Jual (Rp)',
            'Harga Beli (Rp)',
            'SubHarga (Rp)',
            'Diskon (Rp)',
            'Biaya Service (Rp)',
            'Total Bayar (Rp)',
            'Laba (Rp)'
        ];
    }

    public function map($row): array
    {
        static $index = 0;

        if (isset($row['Total Bayar']) && $row['Total Bayar'] === 'Total Laba Service') {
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
                '',
                '',
                $row['Total Bayar'],
                number_format($row['Laba'])
            ];
        }

        $index++;
        return [
            $index,
            $row['Tanggal'],
            $row['No Service'],
            $row['Nama Customer'],
            $row['Sparepart'],
            $row['Jumlah'],
            $row['is_sparepart'] ? number_format($row['Harga Jual']) : $row['Harga Jual'],
            $row['is_sparepart'] ? number_format($row['Harga Beli']) : $row['Harga Beli'],
            $row['is_sparepart'] ? number_format($row['SubHarga']) : $row['SubHarga'],
            $row['is_sparepart'] ? number_format($row['Diskon']) : $row['Diskon'],
            number_format($row['Biaya Service']),
            number_format($row['Total Bayar']),
            number_format($row['Laba'])
        ];
    }
}