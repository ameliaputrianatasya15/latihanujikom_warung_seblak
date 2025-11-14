<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected$fillable =[
        'nama_pelanggan',
        'no_tlp',
        'alamat',
    ];

     // relasi ke model Penjualan
    public function Penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_pelanggan');
    }

   }
