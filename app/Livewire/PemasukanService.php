<?php

namespace App\Livewire;

use App\Models\pemasukan_service;
use Carbon\Carbon;
use Livewire\Component;

class PemasukanService extends Component
{
    public $bulan;
    public $start_date = null;
    public $end_date = null;
    public $history_hapus = [];
    public $pemasukan = [];
    public function filter()
    {
        $pemasukan = pemasukan_service::with(['customer_service', 'transaksi_service.sparepart_service']);
        if ($this->start_date && $this->end_date) {
            $pemasukan->whereBetween('created_at', [
                Carbon::parse($this->start_date)->startOfDay(),
                Carbon::parse($this->end_date)->endOfDay(),
            ]);
        }

        $this->pemasukan = $pemasukan
            ->orderBy('created_at', 'asc')
            ->get();
        $this->dispatch('datatable:reload');
    }
    public function mount()
    {
        $this->bulan = date("Y-m");
        $this->history_hapus = pemasukan_service::onlyTrashed()->with(['transaksi_service.customer_service'])->orderByDesc('deleted_at')->get();
        $this->pemasukan = pemasukan_service::with(['transaksi_service.customer_service', 'transaksi_service.sparepart_service'])->orderByDesc('created_at')->get();
    }

    public function render()
    {
        return view('livewire.pemasukan-service');
    }
}
