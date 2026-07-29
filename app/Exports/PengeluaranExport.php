<?php

namespace App\Exports;

use App\Models\pengeluaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class PengeluaranExport implements FromCollection, WithHeadings, WithMapping, WithEvents, ShouldAutoSize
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
        $query = Pengeluaran::query();

        // Apply date filters if provided
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
        } elseif ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        } elseif ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        // Apply search filter if provided
        if ($this->search) {
            $query->where('deskripsi_pengeluaran', 'like', '%' . $this->search . '%')
                ->orWhere('jumlah', 'like', '%' . $this->search . '%')
                ->orWhere('nominal', 'like', '%' . $this->search . '%');
        }

        return $query->get();
    }
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $lastRow = $event->sheet->getHighestRow();

                $event->sheet->getStyle('A1:F1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                    ]
                ]);

                $event->sheet->getStyle("A:F")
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

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Deskripsi Pengeluaran',
            'Jumlah',
            'Nominal',
            'Total'
        ];
    }

    public function map($pengeluaran): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            Carbon::parse($pengeluaran->created_at)->translatedFormat('d F Y'),
            $pengeluaran->deskripsi_pengeluaran,
            $pengeluaran->jumlah,
            'Rp ' . number_format($pengeluaran->nominal, 0,'.',''),
            'Rp ' . number_format($pengeluaran->total, 0,'.',''),
        ];
    }
}
