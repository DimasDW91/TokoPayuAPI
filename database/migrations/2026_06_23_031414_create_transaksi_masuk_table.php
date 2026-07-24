<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('transaksi_masuk', function (Blueprint $table) {
            $table->id('id_masuk');
            $table->foreignId('id_supplier')->constrained('supplier', 'id_supplier')->onDelete('cascade');
            $table->dateTime('tgl_masuk');
            $table->integer('total_harga')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('transaksi_masuk');
    }
};
