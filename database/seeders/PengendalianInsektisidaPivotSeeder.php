<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Pengendalian;
use App\Models\Insektisida;

class PengendalianInsektisidaPivotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Ambil semua ID dari tabel Pengendalian dan Insektisida
        $pengendalianIds = Pengendalian::pluck('id')->all();
        $insektisidaIds = Insektisida::pluck('id')->all();

        // Periksa apakah kedua tabel memiliki data
        if (empty($pengendalianIds)) {
            echo "Warning: No data found in Pengendalian table. Skipping seeding.\n";
            return;
        }

        if (empty($insektisidaIds)) {
            echo "Warning: No data found in Insektisida table. Skipping seeding.\n";
            return;
        }

        $pivotData = [];

        // Buat data hubungan "many-to-many"
        foreach ($pengendalianIds as $pengendalianId) {
            foreach ($insektisidaIds as $insektisidaId) {
                $pivotData[] = [
                    'pengendalian_id' => $pengendalianId,
                    'insektisida_id' => $insektisidaId,
                    // created_at dan updated_at dihilangkan karena tidak ada di tabel
                ];
            }
        }

        // Masukkan data ke dalam pivot table
        DB::table('pengendalian_insektisida_pivot')->insert($pivotData);


        echo "Successfully seeded " . count($pivotData) . " entries into pengendalian_insektisida.\n";
    }
}
