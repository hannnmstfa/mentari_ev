<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class pengeluaran extends Model
{
    use SoftDeletes;
    protected $table = "pengeluaran";
    protected $fillable = [
        "deskripsi_pengeluaran",
        "jumlah",
        "nominal",
        "total",
    ];
    // public $timestamps = false;
    public function getFormattedUpdatedAtAttribute()
    {
        return $this->updated_at->format('d-m-Y'); // Format: YYYY-MM-DD
    }
}