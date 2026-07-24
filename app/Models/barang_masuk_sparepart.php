<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barang_masuk_sparepart extends Model
{
    protected $table = "barang_masuk_sparepart";

    protected $fillable = [
        'sparepart_id',
        'jumlah',
        'harga_beli',
        'total_bayar',
    ];
    
    public function sparepart()
    {
        return $this->belongsTo(sparepart::class);
    }
}