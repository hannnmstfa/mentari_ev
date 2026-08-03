<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class pembeli extends Model
{
     use SoftDeletes;
    protected $table = "pembeli";
    protected $fillable = [
        "no_pembelian",
        "nama_pembeli",
        "alamat",
        "noHP",
        "total_dibayar",
        "tanggal_kirim",
    ];
    // public $timestamps = false;
    public function transaksi_jual()
    {
        return $this->belongsTo(transaksi_jual::class);
    }
    public function pemasukan()
    {
        return $this->belongsTo(Pemasukan::class);
    }
}
