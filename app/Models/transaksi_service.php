<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class transaksi_service extends Model
{
    use SoftDeletes;
    protected $table = "transaksi_service";
    protected $fillable = [
        "sparepart_id",
        "customer_service_id",
        "jumlah",
        "diskon",
        "subtotal",
        "biaya_service",
        "metode_pembayaran",
        "status",
    ];
    public function sparepart()
    {
        return $this->belongsTo(sparepart::class);
    }
    public function pemasukan_service()
    {
        return $this->belongsTo(pemasukan_service::class);
    }

    public function customer_service()
    {
        return $this->belongsTo(customer_service::class)->withTrashed();
    }
}