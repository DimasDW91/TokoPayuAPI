<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_kategori',
        'nama_produk',
        'barcode',
        'harga_beli',
        'harga_jual',
        'stok',
        'stok_minimum',
        'satuan',
    ];

    protected $casts = [
        'harga_beli'    => 'integer',
        'harga_jual'    => 'integer',
        'stok'          => 'integer',
        'stok_minimum'  => 'integer',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function detailTransaksiMasuks()
    {
        return $this->hasMany(DetailTransaksiMasuk::class, 'id_produk', 'id_produk');
    }

    public function detailTransaksiKeluars()
    {
        return $this->hasMany(DetailTransaksiKeluar::class, 'id_produk', 'id_produk');
    }

    /**
     * Scope untuk produk dengan stok di bawah minimum.
     */
    public function scopeStokMinimum($query)
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }
}
