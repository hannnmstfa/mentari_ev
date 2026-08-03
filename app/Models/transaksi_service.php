<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class transaksi_service extends Model
{
    use SoftDeletes;
    protected $table = "transaksi_service";
    protected $fillable = [
        "customer_service_id",
        "total_harga",
        "biaya_service",
        "metode_pembayaran",
        "is_sparepart",
    ];
    // public $timestamps = false;
    // public function sparepart()
    // {
    //     return $this->belongsTo(sparepart::class);
    // }
    // public function pemasukan_service()
    // {
    //     return $this->belongsTo(pemasukan_service::class);
    // }
    public function sparepart_service(){
        return $this->hasMany(SparepartService::class);
    }

    public function customer_service()
    {
        return $this->belongsTo(customer_service::class)->withTrashed();
    }
    public function getLabaAttribute(){
        return $this->sparepart_service->sum(function ($item){
            return $item->subtotal - ($item->sparepart->harga_beli_sparepart * $item->jumlah);
        });
    }
}