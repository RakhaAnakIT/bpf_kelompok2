<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GambarBarang extends Model
{
    protected $table = 'gambar_barang';
    protected $primaryKey = 'gambar_barang_id';
    protected $fillable = [
        'pembeli_penjual_id',
        'gambar',
        'urutan',
    ];

    public function barang()
    {
        return $this->belongsTo(PenjualPembeli::class, 'pembeli_penjual_id', 'pembeli_penjual_id');
    }
}
