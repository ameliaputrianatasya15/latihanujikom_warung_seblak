<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('penjualans')->insert([
            'id_pelanggan' => 2,
            'tgl' => '10-10-2025',
            'total' => 10000,
            'bayar' => 10000,
            'diskon' =>0,
            'id_kasir' =>2,
            'status' =>'lunas'
        ]);
    }
}
