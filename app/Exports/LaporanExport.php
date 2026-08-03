<?php

namespace App\Exports;

use App\Models\barang_masuk;
use App\Models\barang_masuk_sparepart;
use App\Models\customer_service;
use App\Models\Pemasukan;
use App\Models\pengeluaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LaporanExport implements FromCollection, WithHeadings, WithMapping, WithEvents, ShouldAutoSize, WithTitle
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
        return 'Laporan Keuangan Kotor';
    }

    public function collection()
    {
        $start_date = Carbon::parse($this->startDate)->startOfDay();
        $end_date = Carbon::parse($this->endDate)->endOfDay();

        // Generate all dates in range
        $dates = collect();
        $currentDate = Carbon::parse($start_date);
        $endDate = Carbon::parse($end_date);
        while ($currentDate <= $endDate) {
            $dates->push($currentDate->format('Y-m-d'));
            $currentDate->addDay();
        }

        // Get pemasukan from services (service dan sparepart)
        $serviceIncomes = customer_service::whereDate('updated_at', '>=', $start_date)
            ->whereDate('updated_at', '<=', $end_date)
            ->selectRaw('DATE(updated_at) as date, SUM(total_dibayar) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        // Get pemasukan dari penjualan sepeda
        $salesIncomes = Pemasukan::whereDate('updated_at', '>=', $start_date)
            ->whereDate('updated_at', '<=', $end_date)
            ->selectRaw('DATE(updated_at) as date, SUM(jumlah) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        // Get pengeluaran
        $expenses = pengeluaran::whereDate('updated_at', '>=', $start_date)
            ->whereDate('updated_at', '<=', $end_date)
            ->selectRaw('DATE(updated_at) as date, SUM(total) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        // Compile report data
        $reportData = $dates->map(function ($date) use ($serviceIncomes, $salesIncomes, $expenses) {
            $pemasukan_sepeda = $salesIncomes[$date] ?? 0;
            $pemasukan_service = $serviceIncomes[$date] ?? 0;
            $pengeluaran = $expenses[$date] ?? 0;
            $pendapatan = ($pemasukan_sepeda + $pemasukan_service) - $pengeluaran;

            return [
                'date' => $date,
                'pemasukan_sepeda' => $pemasukan_sepeda,
                'pemasukan_service' => $pemasukan_service,
                'pengeluaran' => $pengeluaran,
                'pendapatan' => $pendapatan,
            ];
        });

        // Add total row
        $totalPemasukanSepeda = $reportData->sum('pemasukan_sepeda');
        $totalPemasukanService = $reportData->sum('pemasukan_service');
        $totalPengeluaran = $reportData->sum('pengeluaran');
        $totalPendapatan = $reportData->sum('pendapatan');

        $reportData->push([
            'date' => 'total',
            'pemasukan_sepeda' => $totalPemasukanSepeda,
            'pemasukan_service' => $totalPemasukanService,
            'pengeluaran' => $totalPengeluaran,
            'pendapatan' => $totalPendapatan
        ]);

        return $reportData;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Penjualan Sepeda (Rp)',
            'Penjualan Service & Sparepart (Rp)',
            'Pengeluaran (Rp)',
            'Pendapatan (Rp)'
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $event->sheet->getStyle('A1:F1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                    ],
                    'alignment' => [
                        'vertical' => 'center',
                        'horizontal' => 'center'
                    ]
                ]);
                $event->sheet->getStyle('A:F')->applyFromArray([
                    'alignment' => [
                        'vertical' => 'center',
                        'horizontal' => 'center'
                    ]
                ]);

                // Auto height
                foreach ($event->sheet->getRowDimensions() as $row) {
                    $row->setRowHeight(-1);
                }
            },
        ];
    }

    public function map($row): array
    {
        static $index = 0;

        if ($row['date'] === 'total') {
            return [
                '',
                '',
                '',
                '',
                'TOTAL PENDAPATAN',
                number_format($row['pendapatan'])
            ];
        }

        $index++;
        return [
            $index,
            Carbon::parse($row['date'])->translatedFormat('d F Y'),
            number_format($row['pemasukan_sepeda']),
            number_format($row['pemasukan_service']),
            number_format($row['pengeluaran']),
            number_format($row['pendapatan'])
        ];
    }
}