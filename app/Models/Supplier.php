<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'supplier';
    protected $primaryKey = 'id_supplier';

    protected $fillable = [
        'nama_supplier',
        'kontak',
        'alamat',
    ];

    public function transaksiMasuks()
    {
        return $this->hasMany(TransaksiMasuk::class, 'id_supplier', 'id_supplier');
    }
}
