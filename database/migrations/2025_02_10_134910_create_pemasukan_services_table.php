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
        Schema::create('pemasukan_service', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_service_id')->constrained('customer_service');
            $table->foreignId('transaksi_service_id')->nullable()->constrained('transaksi_service');
            $table->timestamps();
             $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemasukan_service');
    }
};