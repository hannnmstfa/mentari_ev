<?php

namespace App\Exports;

use App\Models\pemasukan_service;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class PemasukanServiceExport implements FromCollection, WithHeadings, WithMapping, WithEvents, ShouldAutoSize
{
    protected $startDate;
    protected $endDate;
    protected $search;

    public function __construct($startDate = null, $endDate = null, $search = null)
    {
        $this->startDate = $startDate ? Carbon::parse($startDate) : null;
        $this->endDate = $endDate ? Carbon::parse($endDate) : null;
        $this->search = $search;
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

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'No Service',
            'Nama Customer',
            'Sparepart',
            'Harga Sparepart',
            'Diskon',
            'Subtotal Harga',
            'Biaya Service',
            'Total Bayar'
        ];
    }
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $lastRow = $event->sheet->getHighestRow();
                // Wrap text kolom Sparepart, Harga, Diskon
                $event->sheet->getStyle('E:G')
                    ->getAlignment()
                    ->setWrapText(true);

                $event->sheet->getStyle('A1:J1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                    ],
                ]);

                $event->sheet->getStyle("A:D")
                    ->applyFromArray([
                        'alignment' => [
                            'vertical' => 'center',
                            'horizontal' => 'center',
                        ],
                    ]);
                $event->sheet->getStyle("H:J")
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

    public function map($data): array
    {
        static $index = 1;

        $transaksiService = $data->transaksi_service;

        $sparepartList = [];
        $hargaList = [];
        $diskonList = [];

        if ($transaksiService && $transaksiService->sparepart_service->isNotEmpty()) {

            foreach ($transaksiService->sparepart_service as $item) {

                $sparepartList[] =
                    ($item->sparepart->nama_sparepart ?? '-') .
                    ' (x' . ($item->jumlah ?? 0) . ')';

                $hargaList[] =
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
            $harga = implode("\n", $hargaList);
            $diskon = implode("\n", $diskonList);

            $subtotal = 'Rp ' . number_format(
                $transaksiService->subtotal ?? 0,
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

        } else {

            $sparepart = '-';
            $harga = '-';
            $diskon = '-';
            $subtotal = '-';

            $biayaService = 'Rp ' . number_format(
                $data->customer_service->total_dibayar,
                0,
                ',',
                '.'
            );
        }

        return [
            $index++,
            Carbon::parse($data->created_at)->isoFormat('dddd, DD MMMM YYYY'),
            $data->customer_service->no_service,
            $data->customer_service->nama_customer,
            $sparepart,
            $harga,
            $diskon,
            $subtotal,
            $biayaService,
            'Rp ' . number_format(
                $data->customer_service->total_dibayar,
                0,
                ',',
                '.'
            ),
        ];
    }
}