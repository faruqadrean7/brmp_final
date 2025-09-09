<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InsektisidaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $insektisida = [
            [
                'id' => Str::uuid(),
                'nama' => 'Alphadine 6 GR',
                'bahan_aktif' => 'Dimehipo 6%',
                'sasaran' => 'Lalat Kacang, Lalat Batang, Lalat Pucuk',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid(),
                'nama' => 'Basban 200 EC',
                'bahan_aktif' => 'Kloropirifos 200 g/l',
                'sasaran' => 'Lalat Kacang, Lalat Batang, Lalat Pucuk',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid(),
                'nama' => 'Bassa 500 EC',
                'bahan_aktif' => 'BPMC 480 g/l',
                'sasaran' => 'Lalat Kacang, Lalat Batang, Lalat Pucuk',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Anda bisa menambahkan data insektisida lainnya di sini
        ];

        DB::table('insektisida')->insert($insektisida);
    }
}
