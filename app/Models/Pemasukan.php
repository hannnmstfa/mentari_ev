<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pemasukan extends Model
{

    use SoftDeletes;
    protected $table = "pemasukan";
    protected $fillable = [
        "transaksi_jual_id",
        "jumlah"

    ];
    // public $timestamps = false;
    public function transaksi_jual()
    {
        return $this->belongsTo(transaksi_jual::class, 'transaksi_jual_id')->withTrashed();
    }
    public function pembeli()
    {
        return $this->belongsTo(pembeli::class);
    }
    public function tagihan()
    {
        return $this->belongsTo(tagihan::class);
    }
    public function product()
    {
        return $this->belongsTo(product::class);
    }
}
