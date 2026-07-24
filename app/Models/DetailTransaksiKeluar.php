<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksiKeluar extends Model
{
    use HasFactory;

    protected $table = 'detail_transaksi_keluar';
    protected $primaryKey = 'id_detail_keluar';

    protected $fillable = [
        'id_keluar',
        'id_produk',
        'jumlah',
        'harga_jual_saat_ini',
    ];

    protected $casts = [
        'jumlah'              => 'integer',
        'harga_jual_saat_ini' => 'integer',
    ];

    public function transaksiKeluar()
    {
        return $this->belongsTo(TransaksiKeluar::class, 'id_keluar', 'id_keluar');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
