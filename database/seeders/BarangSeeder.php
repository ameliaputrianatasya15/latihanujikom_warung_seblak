<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('barangs')->insert([
            'nama_barang' => 'kerupuk kemplang',
            'harga' => 50000,
            'satuan' => 'cup',
            'stok' => 50,
            'photo' => 'kurupuk kempalang.jpg'
        ]);
    }
}
