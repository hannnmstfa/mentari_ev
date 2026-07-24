<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class transaksi_jual extends Model
{
    use SoftDeletes;
    protected $table = "transaksi_jual";
    protected $fillable = [
        "product_id",
        "pembeli_id",
        "jumlah",
        "diskon",
        "subtotal",
        "metode_pembayaran",
        "status",
    ];
    public function product()
    {
        return $this->belongsTo(product::class);
    }
    public function tagihan()
    {
        return $this->belongsTo(tagihan::class);
    }

    public function pembeli()
    {
        return $this->belongsTo(pembeli::class)->withTrashed();
    }
    public function pemasukan()
    {
        return $this->belongsTo(Pemasukan::class);
    }
}
