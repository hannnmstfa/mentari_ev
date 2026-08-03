<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tagihan extends Model
{
    use SoftDeletes;
    protected $table = "tagihan";
    protected $fillable = [
        "transaksi_jual_id",
        "status",
        "tagihan"
    ];
    // public $timestamps = false;
    public function transaksi_jual()
    {
        return $this->belongsTo(transaksi_jual::class)->withTrashed();
    }
    public function pembeli()
    {
        return $this->belongsTo(pembeli::class);
    }
    public function product()
    {
        return $this->belongsTo(product::class);
    }
}
