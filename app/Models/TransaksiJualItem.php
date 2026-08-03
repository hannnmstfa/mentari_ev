<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiJualItem extends Model
{
    protected $fillable = [
        'transaksi_jual_id',
        'product_id',
        'jumlah',
        'harga',
        'diskon',
        'subtotal',
    ];
    // public $timestamps = false;
    public function product(){
        return $this->belongsTo(product::class);
    }
}
