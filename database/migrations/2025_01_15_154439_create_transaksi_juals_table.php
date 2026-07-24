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
        Schema::create('transaksi_jual', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('product')->cascadeOnDelete();
            $table->foreignId('pembeli_id')->constrained('pembeli')->cascadeOnDelete(); // Relasi ke tabel pembeli
            $table->integer('jumlah');
            $table->integer('diskon')->default(0);
            $table->integer('subtotal');
            $table->string('metode_pembayaran'); // Menyimpan metode pembayaran (e.g., kredit, tunai)
            $table->string('status')->default('belum_lunas'); // Status pembayaran (e.g., belum_lunas, lunas)
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_jual');
    }
};
