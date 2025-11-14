<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
     protected$fillable =[
    'no_nota',
    'id_pelanggan',
    'tgl',
    'total',
    'bayar',
    'diskon',
    'id_kasir',
    'status',
    ];

    // relasi ke model Pelanggan
    public function Pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

     // relasi ke model Kasir
    public function Kasir()
    {
        return $this->belongsTo(Kasir::class, 'id_kasir');
    }

     // relasi ke model DetailPenjualan
    public function DetailPenjualan()
    {
        return $this->belongsTo(DetailPenjualan::class, 'id_nota');
    }
}
