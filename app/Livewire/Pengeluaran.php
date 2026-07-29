<?php

namespace App\Livewire;

use App\Models\pengeluaran as ModelsPengeluaran;
use Livewire\Component;

class Pengeluaran extends Component
{
    public $bulan;
    public $history_hapus = [];
    public $pengeluaran = [];
    public $start_date = null;
    public $end_date = null;
    public function mount()
    {
        $this->bulan = date("Y-m");
        $this->pengeluaran = ModelsPengeluaran::orderByDesc('created_at')->get();
        $this->history_hapus = ModelsPengeluaran::onlyTrashed()->orderByDesc('created_at')->get();
    }
    public function render()
    {
        return view('livewire.pengeluaran');
    }
}
