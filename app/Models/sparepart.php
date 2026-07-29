<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class sparepart extends Model
{
    protected $table = "sparepart";

    protected $fillable = [
        'kode_sparepart',
        'nama_sparepart',
        'gambar_sparepart',
        'stok_sparepart',
        'harga_beli_sparepart',
        'harga_jual_sparepart',

    ];
    public function barang_masuk_sparepart()
    {
        return $this->belongsTo(barang_masuk_sparepart::class);
    }
    public function sparepart_service(){
        return $this->belongsTo(SparepartService::class);
    }
}