<?php

namespace App\Exports;

use App\Models\pengeluaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class PengeluaranExport implements FromCollection, WithHeadings, WithMapping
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
            number_format($pengeluaran->nominal),
            number_format($pengeluaran->total)
        ];
    }
}
