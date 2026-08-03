<?php

namespace App\Exports;

use App\Models\transaksi_jual;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class TransaksiSepedaSheet implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithEvents,
    ShouldAutoSize,
    WithTitle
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
        return 'Laporan Penjualan Sepeda';
    }

    public function collection()
    {
        $transaksi = transaksi_jual::with([
            'transaksi_jual_items.product',
            'pembeli'
        ])
            ->where('status', 'lunas')
            ->whereBetween('created_at', [
                $this->startDate,
                $this->endDate
            ])
            ->get();

        $data = collect();

        foreach ($transaksi as $trx) {

            foreach ($trx->transaksi_jual_items as $item) {

                $hargaJual = $item->harga ?? 0;
                $hargaBeli = $item->product->harga_beli ?? 0;
                $jumlah = $item->jumlah ?? 0;
                $diskon = $item->diskon ?? 0;

                // Subtotal harga jual
                $subHarga = $hargaJual * $jumlah;

                // Total bayar setelah diskon
                $totalBayar = $subHarga - $diskon;

                // Laba
                $laba = (($hargaJual - $hargaBeli) * $jumlah) - $diskon;

                $this->totalLaba += $laba;

                $data->push([
                    'tanggal' => $trx->created_at,
                    'no_pembelian' => $trx->pembeli->no_pembelian ?? '-',
                    'nama_pembeli' => $trx->pembeli->nama_pembeli ?? '-',
                    'nama_produk' => $item->product->nama ?? '-',
                    'jumlah' => $jumlah,
                    'harga_jual' => $hargaJual,
                    'harga_beli' => $hargaBeli,
                    'subharga' => $subHarga,
                    'diskon' => $diskon,
                    'total_bayar' => $totalBayar,
                    'laba' => $laba,
                ]);
            }
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'No Pembelian',
            'Nama Pembeli',
            'Nama Produk',
            'Jumlah',
            'Harga Jual (Rp)',
            'Harga Beli (Rp)',
            'SubHarga (Rp)',
            'Diskon (Rp)',
            'Total Bayar (Rp)',
            'Laba (Rp)',
        ];
    }

    public function map($row): array
    {
        static $index = 0;

        $index++;

        return [
            $index,
            $row['tanggal']
                ? $row['tanggal']->format('d-m-Y')
                : '',
            $row['no_pembelian'],
            $row['nama_pembeli'],
            $row['nama_produk'],
            $row['jumlah'],
            'Rp' . number_format($row['harga_jual'], 0, ',', '.'),
            'Rp' . number_format($row['harga_beli'], 0, ',', '.'),
            'Rp' . number_format($row['subharga'], 0, ',', '.'),
            'Rp' . number_format($row['diskon'], 0, ',', '.'),
            'Rp' . number_format($row['total_bayar'], 0, ',', '.'),
            'Rp' . number_format($row['laba'], 0, ',', '.'),
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet;

                // Header
                $sheet->getStyle('A1:L1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                    ],
                    'alignment' => [
                        'vertical' => 'center',
                        'horizontal' => 'center',
                    ],
                ]);

                // Semua data rata tengah
                $sheet->getStyle('A:L')->applyFromArray([
                    'alignment' => [
                        'vertical' => 'center',
                        'horizontal' => 'center',
                    ],
                ]);

                // Cari baris terakhir
                $highestRow = $sheet->getHighestRow();

                // Tambahkan total laba
                $totalRow = $highestRow + 1;

                $sheet->setCellValue(
                    "K{$totalRow}",
                    'Total Laba Sepeda'
                );

                $sheet->setCellValue(
                    "L{$totalRow}",
                    number_format($this->totalLaba, 0, ',', '.')
                );

                $sheet->getStyle("K{$totalRow}:L{$totalRow}")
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
                foreach ($sheet->getRowDimensions() as $row) {
                    $row->setRowHeight(-1);
                }
            },
        ];
    }
}