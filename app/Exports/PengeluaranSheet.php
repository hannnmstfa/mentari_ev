<?php

namespace App\Exports;

use App\Models\pengeluaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class PengeluaranSheet implements FromCollection, WithHeadings, WithTitle, WithMapping, WithEvents, ShouldAutoSize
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
        return 'Laporan Pengeluaran';
    }
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet;

                $event->sheet->getStyle('A1:E1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                    ]
                ]);

                $event->sheet->getStyle("A:E")
                    ->applyFromArray([
                        'alignment' => [
                            'vertical' => 'center',
                            'horizontal' => 'center',
                        ],
                    ]);
                // Cari baris terakhir
                $highestRow = $sheet->getHighestRow();

                // Tambahkan total laba
                $totalRow = $highestRow;

                $sheet->getStyle("D{$totalRow}:E{$totalRow}")
                    ->applyFromArray([
                        'font' => [
                            'bold' => true,
                        ],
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
        $pengeluaran = pengeluaran::whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)
            ->orderBy('created_at', 'desc')
            ->get();

        $formatted = $pengeluaran->map(function ($item) {
            return [
                'Tanggal' => $item->created_at->format('d M Y'),
                'Deskripsi' => $item->deskripsi_pengeluaran,
                'Jumlah' => $item->jumlah,
                'Total' => $item->total
            ];
        });

        $totalPengeluaran = $pengeluaran->sum('total');

        $result = $formatted->toArray();
        $result[] = [
            'Tanggal' => '',
            'Deskripsi' => '',
            'Jumlah' => '',
            'Total' => $totalPengeluaran
        ];

        return collect($result);
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Deskripsi',
            'Jumlah',
            'Nominal (Rp)' // Changed from 'Total (Rp)' to match blade
        ];
    }

    public function map($row): array
    {
        static $index = 0;

        // Baris total
        if (isset($row['Total']) && empty($row['Deskripsi'])) {
            return [
                '',
                '',
                '',
                'Total Pengeluaran', // Moved to column 4 to match blade
                number_format($row['Total'])
            ];
        }

        $index++;
        return [
            $index,
            $row['Tanggal'],
            $row['Deskripsi'],
            $row['Jumlah'],
            number_format($row['Total']) // Total is shown in Nominal column
        ];
    }
}