<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barang_masuk extends Model
{
    protected $table = "barang_masuk";

    protected $fillable = [
        'product_id',
        'jumlah',
        'harga_beli',
        'total_bayar',
    ];
    // public $timestamps = true;
    public function product()
    {
        return $this->belongsTo(product::class);
    }
}
