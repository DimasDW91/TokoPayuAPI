<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiMasuk extends Model
{
    use HasFactory;

    protected $table = 'transaksi_masuk';
    protected $primaryKey = 'id_masuk';

    protected $fillable = [
        'id_supplier',
        'tgl_masuk',
        'total_harga',
    ];

    protected $casts = [
        'tgl_masuk'   => 'datetime',
        'total_harga' => 'integer',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    public function details()
    {
        return $this->hasMany(DetailTransaksiMasuk::class, 'id_masuk', 'id_masuk');
    }
}
