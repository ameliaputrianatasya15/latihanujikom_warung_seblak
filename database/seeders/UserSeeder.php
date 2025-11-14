<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('Users')->insert([
            'name' => 'meyden',
            'email' => 'amey1@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
    }
}
