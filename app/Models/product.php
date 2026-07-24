<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $table = "product";

    protected $fillable = [
        'kode_barang',
        'nama',
        'warna',
        'gambar',
        'stok',
        'harga_beli',
        'harga_jual',

    ];



    public function barang_masuk()
    {
        return $this->belongsTo(barang_masuk::class);
    }
    public $timestamps = true;
}