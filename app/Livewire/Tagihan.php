<?php

namespace App\Livewire;

use App\Models\tagihan as ModelsTagihan;
use Carbon\Carbon;
use Livewire\Component;

class Tagihan extends Component
{
    public $tagihan = [];
    public $start_date = null;
    public $end_date = null;
        public function filter()
    {
        $tagihan = ModelsTagihan::with(['transaksi_jual']);
        if ($this->start_date && $this->end_date) {
            $tagihan->whereBetween('created_at', [
                Carbon::parse($this->start_date)->startOfDay(),
                Carbon::parse($this->end_date)->endOfDay(),
            ]);
        }

        $this->tagihan = $tagihan
            ->orderBy('created_at', 'asc')
            ->get();
        $this->dispatch('datatable:reload');
    }
    public function mount(){
        $this->tagihan = ModelsTagihan::with(['transaksi_jual.pemasukan'])->get();
    }
    public function render()
    {
        return view('livewire.tagihan');
    }
}
