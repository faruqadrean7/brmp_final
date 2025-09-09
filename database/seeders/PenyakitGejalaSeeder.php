<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\OrgPenTan; // Asumsi ini adalah model untuk penyakit
use App\Models\Gejala;    // Ganti dengan nama model yang sesuai untuk gejala

class PenyakitGejalaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Ambil semua ID dari tabel OrgPenTan (penyakit) dan Gejala
        $orgPenTanIds = OrgPenTan::pluck('id')->all();
        $gejalaIds = Gejala::pluck('id')->all();

        // Periksa apakah kedua tabel memiliki data
        if (empty($orgPenTanIds)) {
            echo "Warning: No data found in OrgPenTan table. Skipping seeding.\n";
            return;
        }

        if (empty($gejalaIds)) {
            echo "Warning: No data found in Gejala table. Skipping seeding.\n";
            return;
        }

        $pivotData = [];

        // Buat data hubungan "many-to-many"
        foreach ($orgPenTanIds as $orgPenTanId) {
            foreach ($gejalaIds as $gejalaId) {
                $pivotData[] = [
                    'org_pen_tan_id' => $orgPenTanId,
                    'gejala_id' => $gejalaId,
                    // Baris created_at dan updated_at dihilangkan karena tidak ada di tabel
                ];
            }
        }

        // Masukkan data ke dalam pivot table
        DB::table('penyakit_gejala')->insert($pivotData);

        echo "Successfully seeded " . count($pivotData) . " entries into penyakit_gejala.\n";
    }
}
