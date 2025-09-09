<?php

// DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            ProvinsiSeeder::class,
            KabupatenSeeder::class,
            BulanSeeder::class,
            KecamatanSeeder::class,
            KecamatanBulanPivotSeeder::class,
            TanamanSeeder::class,
            KomKedelaiSeeder::class,
            KomKacangTanahSeeder::class,
            KomKacangHijauSeeder::class,
            OrgPenTanSeeder::class,
            VarietasKedelaiSeeder::class,
            VarietasKacangTanahSeeder::class,
            VarietasKacangHijauSeeder::class,
            OptVarietasPivotSeeder::class,
            KedelaiVarietasPivotSeeder::class, // Asumsi pivot seeder untuk masing-masing
            KacangTanahVarietasPivotSeeder::class,
            KacangHijauVarietasPivotSeeder::class,
            KedelaiOptPivotSeeder::class,
            KacangTanahOptPivotSeeder::class,
            KacangHijauOptPivotSeeder::class,
            GejalaSeeder::class,
            PengendalianSeeder::class,
            PenyakitGejalaSeeder::class,
            PenyakitPengendalianSeeder::class,
            InsektisidaSeeder::class,
            PengendalianInsektisidaPivotSeeder::class,
            LaporanDeteksiSeeder::class, // Asumsi user_id 1 exist
        ]);
    }
}