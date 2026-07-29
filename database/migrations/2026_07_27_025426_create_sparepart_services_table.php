<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sparepart_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_service_id')->constrained('transaksi_service')->cascadeOnDelete();
            $table->foreignId('sparepart_id')->constrained('sparepart')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->integer('harga_jual_sparepart');
            $table->integer('diskon')->default(0);
            $table->integer('subtotal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sparepart_services');
    }
};
