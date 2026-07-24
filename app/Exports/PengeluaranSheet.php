<?php

namespace App\Exports;

use App\Models\pengeluaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class PengeluaranSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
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