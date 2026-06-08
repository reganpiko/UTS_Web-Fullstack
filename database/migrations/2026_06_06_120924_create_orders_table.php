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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan'); // Nama yang memesan (bisa diganti foreignId ke users kalau pakai sistem login)
            $table->integer('total_harga')->default(0); // Total bayar
            $table->enum('status_pesanan', ['menunggu', 'diproses', 'selesai'])->default('menunggu'); // Status masak
            $table->string('tipe_pesanan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
