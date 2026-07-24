<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('transaksi_keluar', function (Blueprint $table) {
            $table->id('id_keluar');
            $table->dateTime('tgl_keluar');
            $table->enum('jenis_keluar', ['Penjualan', 'Rusak', 'Expired']);
            $table->integer('total_pendapatan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('transaksi_keluar');
    }
};
