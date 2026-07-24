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
        Schema::create('transaksi_service', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sparepart_id')->constrained('sparepart')->cascadeOnDelete();
            $table->foreignId('customer_service_id')->constrained('customer_service')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->integer('diskon')->default(0);
            $table->integer('subtotal');
            $table->integer('biaya_service');
            $table->string('metode_pembayaran');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_service');
    }
};