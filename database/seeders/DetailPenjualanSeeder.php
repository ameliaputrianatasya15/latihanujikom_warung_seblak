<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DetailPenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('detail_penjualans')->insert([
            'no_nota' => 2,
            'id_barang' => 1,
            'harga' => 'cup',
            'stok' => '50000',
            'jumlah' => 3
        ]);
    }
}
