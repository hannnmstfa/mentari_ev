<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparepartService extends Model
{
    public $fillable = [
        'transaksi_service_id',
        'sparepart_id',
        'jumlah',
        'harga_jual_sparepart',
        'diskon',
        'subtotal',
    ];
    // public $timestamps = false;
    public function sparepart(){
        return $this->belongsTo(sparepart::class);
    }
}
