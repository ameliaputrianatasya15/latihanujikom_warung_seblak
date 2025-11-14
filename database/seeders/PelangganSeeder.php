<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('pelanggans')->insert([
            'nama_pelanggan' => 'lala',
            'no_telp' => '083826312545',
            'alamt' => 'jl.cinta no 11, bandung',
        ]);
    }
}
