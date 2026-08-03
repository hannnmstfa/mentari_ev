<?php

namespace App\Exports;

use App\Models\pemasukan_service;
use App\Models\transaksi_service;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class TransaksiSparepartSheet implements
    FromCollection,
    WithHeadings,
    WithTitle,
    WithMapping,
    WithEvents,
    ShouldAutoSize
{
    protected $startDate;
    protected $endDate;

    protected $totalLaba = 0;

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
        $query = pemasukan_service::with(['customer_service', 'transaksi_service.sparepart_service']);

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
        } else {
            if ($this->startDate) {
                $query->whereDate('created_at', '>=', $this->startDate);
            }
            if ($this->endDate) {
                $query->whereDate('created_at', '<=', $this->endDate);
            }
        }

        return $query->get();
    }

    public function map($data): array
    {
        static $index = 1;

        $transaksiService = $data->transaksi_service;

        $sparepartList = [];
        $hargaBeliList = [];
        $hargaJualList = [];
        $diskonList = [];

        if ($transaksiService && $transaksiService->sparepart_service->isNotEmpty()) {

            foreach ($transaksiService->sparepart_service as $item) {

                $sparepartList[] =
                    ($item->sparepart->nama_sparepart ?? '-') .
                    ' (x' . ($item->jumlah ?? 0) . ')';

                $hargaBeliList[] =
                    'Rp ' . number_format(
                        $item->sparepart->harga_beli_sparepart ?? 0,
                        0,
                        ',',
                        '.'
                    );
                $hargaJualList[] =
                    'Rp ' . number_format(
                        $item->harga_jual_sparepart ?? 0,
                        0,
                        ',',
                        '.'
                    );
                $diskonList[] = 'Rp ' . number_format(
                    $item->diskon ?? 0,
                    0,
                    ',',
                    '.'
                );
            }

            $sparepart = implode("\n", $sparepartList);
            $hargaBeli = implode("\n", $hargaBeliList);
            $hargaJual = implode("\n", $hargaJualList);
            $diskon = implode("\n", $diskonList);

            $subtotal = 'Rp ' . number_format(
                $transaksiService->total_harga ?? 0,
                0,
                ',',
                '.'
            );

            $biayaService = 'Rp ' . number_format(
                $transaksiService->biaya_service ?? 0,
                0,
                ',',
                '.'
            );
            $this->totalLaba += $data->transaksi_service->laba;

        } else {

            $sparepart = '-';
            $hargaBeli = '-';
            $hargaJual = '-';
            $diskon = '-';
            $subtotal = '-';

            $biayaService = 'Rp ' . number_format(
                $data->biaya_service,
                0,
                ',',
                '.'
            );
        }

        return [
            $index++,
            Carbon::parse($data->created_at)->isoFormat('DD-MM-YYYY'),
            $data->customer_service->no_service,
            $data->customer_service->nama_customer,
            $sparepart,
            $hargaBeli,
            $hargaJual,
            $diskon,
            $biayaService,
            $subtotal,
            'Rp ' . number_format(
                $data->transaksi_service->laba ?? 0,
                0,
                ',',
                '.'
            ),
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'No Service',
            'Nama Customer',
            'Sparepart',
            'Harga Beli (Rp)',
            'Harga Jual (Rp)',
            'Diskon (Rp)',
            'Biaya Service (Rp)',
            'Total Bayar (Rp)',
            'Laba (Rp)',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet;
                $event->sheet->getStyle('E:H')
                    ->getAlignment()
                    ->setWrapText(true);
                /*
                |--------------------------------------------------------------------------
                | HEADER
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle('A1:M1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                    ],
                    'alignment' => [
                        'vertical' => 'center',
                        'horizontal' => 'center',
                    ],
                ]);

                /*
                |--------------------------------------------------------------------------
                | SEMUA DATA
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle('A:M')->applyFromArray([
                    'alignment' => [
                        'vertical' => 'center',
                        'horizontal' => 'center',
                    ],
                ]);

                /*
                |--------------------------------------------------------------------------
                | BARIS TOTAL LABA
                |--------------------------------------------------------------------------
                */

                $lastRow = $sheet->getHighestRow();

                // Tambahkan total laba
                $totalRow = $lastRow + 1;

                $sheet->setCellValue(
                    "J{$totalRow}",
                    'Total Laba Service'
                );

                $sheet->setCellValue(
                    "K{$totalRow}",
                    'Rp '. number_format($this->totalLaba, 0, ',', '.')
                );
                $sheet->getStyle("J{$totalRow}:K{$totalRow}")
                    ->applyFromArray([
                        'font' => [
                            'bold' => true,
                        ],
                        'alignment' => [
                            'vertical' => 'center',
                            'horizontal' => 'center',
                        ],
                    ]);

                /*
                |--------------------------------------------------------------------------
                | AUTO HEIGHT
                |--------------------------------------------------------------------------
                */

                foreach ($sheet->getRowDimensions() as $row) {
                    $row->setRowHeight(-1);
                }
            },
        ];
    }
}