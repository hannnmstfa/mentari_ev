<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class LaporanPenjualanExport implements WithMultipleSheets
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function sheets(): array
    {
        return [
            new TransaksiSepedaSheet($this->startDate, $this->endDate),
            new TransaksiSparepartSheet($this->startDate, $this->endDate),
             new PengeluaranSheet($this->startDate, $this->endDate),
            new RingkasanLabaSheet($this->startDate, $this->endDate)
        ];
    }
}