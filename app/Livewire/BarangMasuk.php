<?php

namespace App\Livewire;

use App\Models\barang_masuk as BarangMasukModel;
use Carbon\Carbon;
use Livewire\Component;

class BarangMasuk extends Component
{
    public $barang_masuk;
    public $start_date = null;
    public $end_date = null;
    public function filter()
    {
        $query = BarangMasukModel::with('product');

        if ($this->start_date && $this->end_date) {
            $query->whereBetween('created_at', [
                Carbon::parse($this->start_date)->startOfDay(),
                Carbon::parse($this->end_date)->endOfDay(),
            ]);
        }

        $this->barang_masuk = $query
            ->orderBy('created_at', 'asc')
            ->get();
        $this->dispatch('datatable:reload');
    }
    public function mount()
    {
        $this->barang_masuk = BarangMasukModel::with('product')->orderByDesc('created_at')->get();
    }
    public function render()
    {
        return view('livewire.barang-masuk');
    }
}
