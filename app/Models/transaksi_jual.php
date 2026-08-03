<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class transaksi_jual extends Model
{
    use SoftDeletes;
    protected $table = "transaksi_jual";
    protected $fillable = [
        "pembeli_id",
        "total_harga",
        "metode_pembayaran",
        "status",
    ];
    // public $timestamps = false;
    public function transaksi_jual_items()
    {
        return $this->hasMany(TransaksiJualItem::class);
    }
    public function tagihan()
    {
        return $this->belongsTo(tagihan::class, 'transaksi_jual_id')->withTrashed();
    }

    public function pembeli()
    {
        return $this->belongsTo(pembeli::class)->withTrashed();
    }
    public function pemasukan()
    {
        return $this->belongsTo(Pemasukan::class);
    }
    public function getLabaAttribute()
    {
        return $this->transaksi_jual_items->sum(function ($item) {
            return $item->subtotal - ($item->product->harga_beli * $item->jumlah);
        });
    }
}
