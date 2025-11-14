<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailPenjualan extends Model
{
    use HasFactory;

    protected $table = 'detail_penjualans';
    protected $primaryKey = 'id_detail';
    public $timestamps = false;

    protected $fillable = [
        'id_detail',
        'id_penjualan',
        'id_barang',
        'harga',
        'jumlah',
        'subtotal',
    ];

    /**
     * Relasi ke model Penjualan
     * Setiap detail penjualan milik satu transaksi penjualan
     */
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan', 'id');
    }

    /**
     * Relasi ke model Barang
     * Setiap detail berhubungan dengan satu barang
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id');
    }
}
