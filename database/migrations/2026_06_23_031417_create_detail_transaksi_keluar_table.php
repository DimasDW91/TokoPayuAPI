<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('detail_transaksi_keluar', function (Blueprint $table) {
            $table->id('id_detail_keluar');
            $table->foreignId('id_keluar')->constrained('transaksi_keluar', 'id_keluar')->onDelete('cascade');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk')->onDelete('cascade');
            $table->integer('jumlah');
            $table->integer('harga_jual_saat_ini'); // Menyimpan histori harga jual konsumen
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('detail_transaksi_keluar');
    }
};
