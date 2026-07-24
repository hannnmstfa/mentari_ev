<?php

namespace App\Exports;

use App\Models\pemasukan_service;
use App\Models\pengeluaran;
use App\Models\transaksi_jual;
use App\Models\transaksi_service;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMapping;

class RingkasanLabaSheet implements FromCollection, WithHeadings, WithTitle, WithMapping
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
        return 'Ringkasan Laba';
    }

    public function collection()
    {
        // Hitung Total Laba Sepeda
        $totalLabaSepeda = transaksi_jual::with('product')
            ->where('status', 'lunas')
            ->whereDate('updated_at', '>=', $this->startDate)
            ->whereDate('updated_at', '<=', $this->endDate)
            ->get()
            ->sum(function ($item) {
                return $item->subtotal - ($item->product->harga_beli * $item->jumlah);
            });

        // Hitung Total Laba Service
        $transaksiService = transaksi_service::with('sparepart')
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)
            ->get();

        $totalServiceSparepart = $transaksiService->sum(function ($item) {
            $hargaBeli = $item->sparepart->harga_beli_sparepart ?? 0;
            return ($item->subtotal + $item->biaya_service) - ($hargaBeli * $item->jumlah);
        });

        $serviceOnly = pemasukan_service::whereNull('transaksi_service_id')
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)
            ->get()
            ->sum('customer_service.total_dibayar');

        $totalLabaService = $totalServiceSparepart + $serviceOnly;

        // Hitung Total Pengeluaran
        $totalPengeluaran = pengeluaran::whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)
            ->sum('total');

        // Hitung Laba Bersih
        $labaBersih = ($totalLabaSepeda + $totalLabaService) - $totalPengeluaran;

        return collect([
            [
                'description' => 'Total Laba Sepeda',
                'amount' => $totalLabaSepeda
            ],
            [
                'description' => 'Total Laba Service',
                'amount' => $totalLabaService
            ],
            [
                'description' => 'Total Laba',
                'amount' => $totalLabaSepeda + $totalLabaService
            ],
            [
                'description' => 'Total Pengeluaran',
                'amount' => $totalPengeluaran
            ],
            [
                'description' => 'Laba Bersih',
                'amount' => $labaBersih
            ]
        ]);
    }

    public function headings(): array
    {
        return [
            'Keterangan',
            'Jumlah (Rp)'
        ];
    }

    public function map($row): array
    {
        return [
            $row['description'],
            number_format($row['amount'])
        ];
    }
}