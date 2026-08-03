<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class pemasukan_service extends Model
{
    use SoftDeletes;
    protected $table = "pemasukan_service";
    protected $fillable = [
        "customer_service_id",
        "transaksi_service_id",
    ];
    // public $timestamps = false;
    public function transaksi_service()
    {
        return $this->belongsTo(transaksi_service::class)->withTrashed();
    }
    public function customer_service()
    {
        return $this->belongsTo(customer_service::class)->withTrashed();
    }
    // public function sparepart()
    // {
    //     return $this->belongsTo(sparepart::class);
    // }
}