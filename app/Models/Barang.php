<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\barang;
use App\Models\DetailPenjualan;


class Barang extends Model
{
    use HasFactory;
protected $primaryKey='id';
    protected $fillable = [
        'nama_barang',
        'harga',
        'satuan',
        'stok',
        'gambar',
    ];
}
