<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksiMasuk extends Model
{
    use HasFactory;

    protected $table = 'detail_transaksi_masuk';
    protected $primaryKey = 'id_detail_masuk';

    protected $fillable = [
        'id_masuk',
        'id_produk',
        'jumlah',
        'harga_beli_saat_ini',
    ];

    protected $casts = [
        'jumlah'              => 'integer',
        'harga_beli_saat_ini' => 'integer',
    ];

    public function transaksiMasuk()
    {
        return $this->belongsTo(TransaksiMasuk::class, 'id_masuk', 'id_masuk');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
