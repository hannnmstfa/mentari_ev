<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class customer_service extends Model
{
    use SoftDeletes;
    protected $table = "customer_service";
    protected $fillable = [
        "no_service",
        "nama_customer",
        "alamat",
        "noHP",
        "keterangan",
        "total_dibayar",
    ];
    // public $timestamps = false;
    public function transaksi_service()
    {
        return $this->belongsTo(transaksi_service::class);
    }
}