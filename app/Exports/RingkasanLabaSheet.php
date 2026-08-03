<?php

namespace App\Exports;

use App\Models\pemasukan_service;
use App\Models\pengeluaran;
use App\Models\transaksi_jual;
use App\Models\transaksi_service;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;

class RingkasanLabaSheet implements FromCollection, WithHeadings, WithTitle, WithMapping, WithEvents, ShouldAutoSize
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
     public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $lastRow = $event->sheet->getHighestRow();

                $event->sheet->getStyle('A1:B1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                    ]
                ]);

                $event->sheet->getStyle("A:B")
                    ->applyFromArray([
                        'alignment' => [
                            'vertical' => 'center',
                            'horizontal' => 'center',
                        ],
                    ]);

                // Auto height
                foreach ($event->sheet->getRowDimensions() as $row) {
                    $row->setRowHeight(-1);
                }
            },
        ];
    }

    public function collection()
    {
        $transaksi_jual = transaksi_jual::with(['transaksi_jual_items.product', 'pembeli'])
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->where('status', 'lunas')
            ->get();
        $trx_service = transaksi_service::with(['sparepart_service.sparepart', 'customer_service'])
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->get();
        $pengeluarans = pengeluaran::whereBetween('created_at', [$this->startDate, $this->endDate])
            ->get();

        // Hitung Laba Bersih
        $labaBersih = ($transaksi_jual->sum('laba') + $trx_service->sum('laba')) - $pengeluarans->sum('total');

        return collect([
            [
                'description' => 'Total Laba Sepeda',
                'amount' => $transaksi_jual->sum('laba')
            ],
            [
                'description' => 'Total Laba Service',
                'amount' => $trx_service->sum('laba')
            ],
            [
                'description' => 'Total Laba',
                'amount' => $transaksi_jual->sum('laba') + $trx_service->sum('laba')
            ],
            [
                'description' => 'Total Pengeluaran',
                'amount' => $pengeluarans->sum('total')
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