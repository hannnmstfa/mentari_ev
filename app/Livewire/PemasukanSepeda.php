<?php

namespace App\Livewire;

use App\Models\Pemasukan;
use Carbon\Carbon;
use Livewire\Component;

class PemasukanSepeda extends Component
{
    public $bulan;
    public $start_date = null;
    public $end_date = null;
    public $history_hapus = [];
    public $pemasukan = [];
    public function filter(){
        $pemasukan = Pemasukan::with(['transaksi_jual.pembeli', 'transaksi_jual.transaksi_jual_items']);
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
    public function mount(){
        $this->bulan = date("Y-m");
        $this->history_hapus = Pemasukan::onlyTrashed()->with(['transaksi_jual.pembeli', 'transaksi_jual.transaksi_jual_items'])->orderByDesc('deleted_at')->get();
        $this->pemasukan = Pemasukan::with(['transaksi_jual.pembeli', 'transaksi_jual.transaksi_jual_items'])->orderByDesc('created_at')->get();
    }
    public function render()
    {
        return view('livewire.pemasukan-sepeda');
    }
}
