<?php

namespace App\Exports;

use App\Models\pemasukan_service;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class PemasukanServiceExport implements FromCollection, WithHeadings, WithMapping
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
        $query = pemasukan_service::with([
            'customer_service',
            'transaksi_service.sparepart'
        ]);

        if ($this->search) {
            $query->whereHas('customer_service', function ($q) {
                $q->where('nama_customer', 'like', '%' . $this->search . '%')
                    ->orWhere('no_service', 'like', '%' . $this->search . '%')
                    ->orWhere('keterangan', 'like', '%' . $this->search . '%');
            })->orWhereHas('transaksi_service.sparepart', function ($q) {
                $q->where('nama_sparepart', 'like', '%' . $this->search . '%');
            });
        }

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
            'Jumlah Sparepart',
            'Harga Sparepart',
            'Diskon',
            'Subtotal Harga',
            'Biaya Service',
            'Total Bayar'
        ];
    }

    public function map($data): array
    {
        static $index = 0;
        $index++;

        $transaksiService = $data->transaksi_service;
        $sparepart = optional($transaksiService)->sparepart;
        $sparepartName = optional($sparepart)->nama_sparepart ?? '-';

        // Handle jumlah sparepart
        $jumlahSparepart = optional($transaksiService)->jumlah ?? '-';

        // Handle harga sparepart
        $hargaSparepart = '-';
        if ($transaksiService && $sparepart) {
            $hargaSparepart = 'Rp ' . number_format(
                $transaksiService->jumlah * $sparepart->harga_jual_sparepart,
                0,
                ',',
                '.'
            );
        }

        // Handle diskon
        $diskon = '-';
        if ($transaksiService && $transaksiService->diskon !== null) {
            $diskon = 'Rp ' . number_format($transaksiService->diskon, 0, ',', '.');
        }

        // Handle subtotal
        $subtotal = '-';
        if ($transaksiService && $transaksiService->subtotal !== null) {
            $subtotal = 'Rp ' . number_format($transaksiService->subtotal, 0, ',', '.');
        }

        // Handle biaya service (logika baru)
        $biayaServiceValue = 0;
        if ($sparepartName === '-') {
            // Jika tidak ada sparepart, ambil total_dibayar
            $biayaServiceValue = $data->customer_service->total_dibayar;
        } else {
            // Jika ada sparepart, ambil dari biaya_service
            $biayaServiceValue = optional($transaksiService)->biaya_service ?? 0;
        }

        $biayaService = '-';
        if ($biayaServiceValue > 0) {
            $biayaService = 'Rp ' . number_format($biayaServiceValue, 0, ',', '.');
        }

        return [
            $index,
            Carbon::parse($data->updated_at)->isoFormat('dddd, DD MMMM YYYY'),
            $data->customer_service->no_service,
            $data->customer_service->nama_customer,
            $sparepartName,
            $jumlahSparepart,
            $hargaSparepart,
            $diskon,
            $subtotal,
            $biayaService, // Menggunakan nilai yang sudah diolah
            'Rp ' . number_format($data->customer_service->total_dibayar, 0, ',', '.')
        ];
    }
}