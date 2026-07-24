<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiKeluar extends Model
{
    use HasFactory;

    protected $table = 'transaksi_keluar';
    protected $primaryKey = 'id_keluar';

    protected $fillable = [
        'tgl_keluar',
        'jenis_keluar',
        'total_pendapatan',
    ];

    protected $casts = [
        'tgl_keluar'       => 'datetime',
        'total_pendapatan' => 'integer',
    ];

    public function details()
    {
        return $this->hasMany(DetailTransaksiKeluar::class, 'id_keluar', 'id_keluar');
    }
}
