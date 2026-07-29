<?php

namespace App\Exports;

use App\Models\Pemasukan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class PemasukanExport implements FromCollection, WithHeadings, WithMapping, WithEvents, ShouldAutoSize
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
        $query = Pemasukan::with(['transaksi_jual.transaksi_jual_items', 'transaksi_jual.pembeli']);

        if ($this->search) {
            $query->whereHas('transaksi_jual.pembeli', function ($q) {
                $q->where('nama_pembeli', 'like', '%' . $this->search . '%')
                    ->orWhere('no_pembelian', 'like', '%' . $this->search . '%');
            })->orWhereHas('transaksi_jual.product', function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('updated_at', [$this->startDate, $this->endDate]);
        } else {
            if ($this->startDate) {
                $query->where('updated_at', '>=', $this->startDate);
            }
            if ($this->endDate) {
                $query->where('updated_at', '<=', $this->endDate);
            }
        }
        // dd($query->get());
        return $query->get();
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

                $event->sheet->getStyle('A1:K1')->applyFromArray([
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
                $event->sheet->getStyle("H:K")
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
            'No Pembelian',
            'Nama Pembeli',
            'Produk',
            'Diskon',
            'Subtotal',
            'Total Bayar',
            'Jumlah Bayar',
            'Metode Pembayaran',
            'Status',
        ];
    }

    public function map($data): array
    {
        static $index = 1;
        $transaksi_jual = $data->transaksi_jual;
        $productList = [];
        $diskonList = [];
        $subtotalList = [];

        foreach ($transaksi_jual->transaksi_jual_items as $produk) {
            $productList[] = $produk->product->kode_barang . ' - ' . $produk->product->nama . ' @Rp' . number_format($produk->harga, 0, ',', '.') . ' (x' . $produk->jumlah . ')';
            $diskonList[] = 'Rp ' . number_format($produk->diskon, 0, ',', '.');
            $subtotalList[] = 'Rp ' . number_format($produk->subtotal, 0, ',', '.');
        }
        $product = implode("\n", $productList);
        $diskon = implode("\n", $diskonList);
        $subtotal = implode("\n", $subtotalList);

        return [
            $index++,
            Carbon::parse($data->created_at)->isoFormat('ddd, DD MMM YYYY'),
            $transaksi_jual->pembeli->no_pembelian,
            $transaksi_jual->pembeli->nama_pembeli,
            $product,
            $diskon,
            $subtotal,
            'Rp ' . number_format($transaksi_jual->total_harga, 0,',', '.'),
            'Rp ' . number_format($data->jumlah, 0, ',', '.'),
            strtoupper($transaksi_jual->metode_pembayaran),
            ucwords(str_replace('_', ' ', $transaksi_jual->status)),
        ];
    }
}