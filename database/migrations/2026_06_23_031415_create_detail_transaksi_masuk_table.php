<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('detail_transaksi_masuk', function (Blueprint $table) {
            $table->id('id_detail_masuk');
            $table->foreignId('id_masuk')->constrained('transaksi_masuk', 'id_masuk')->onDelete('cascade');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk')->onDelete('cascade');
            $table->integer('jumlah');
            $table->integer('harga_beli_saat_ini'); // Menyimpan histori harga modal
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('detail_transaksi_masuk');
    }
};
