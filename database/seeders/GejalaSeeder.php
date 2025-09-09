<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GejalaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('gejala')->insert([
            [
                'id' => Str::uuid(),
                'bagian_tanaman' => 'akar',
                'deskripsi' => 'Pembusukan di dekat akar',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid(),
                'bagian_tanaman' => 'batang',
                'deskripsi' => 'Batang layu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid(),
                'bagian_tanaman' => 'batang',
                'deskripsi' => 'Terdapat lubang gerekan larva',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid(),
                'bagian_tanaman' => 'daun',
                'deskripsi' => 'Bintik putih pada daun pertama atau kedua',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid(),
                'bagian_tanaman' => 'polong',
                'deskripsi' => 'Polong berubah warna',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}