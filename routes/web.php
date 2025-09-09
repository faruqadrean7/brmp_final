<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VarietasController;
use App\Http\Controllers\OptController;
use App\Http\Controllers\DeteksiController;
use App\Http\Controllers\RegionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Peta Routes
Route::get('/peta', [HomeController::class, 'peta'])->name('peta');
Route::get('/peta/data', [HomeController::class, 'getMapData'])->name('peta.data');


Route::get('/kabupaten/{provinsi}', [RegionController::class, 'getKabupaten']);
Route::get('/kecamatan/{kabupaten}', [RegionController::class, 'getKecamatan']);

// Varietas Routes
Route::prefix('varietas')->name('varietas.')->group(function () {
    Route::get('/', [VarietasController::class, 'index'])->name('index');
    Route::get('/kedelai', [VarietasController::class, 'kedelai'])->name('kedelai');
    Route::get('/kacang-tanah', [VarietasController::class, 'kacangTanah'])->name('kacang-tanah');
    Route::get('/kacang-hijau', [VarietasController::class, 'kacangHijau'])->name('kacang-hijau');
    Route::get('/{type}/{id}', [VarietasController::class, 'show'])->name('show');
});

// OPT Routes
Route::prefix('opt')->name('opt.')->group(function () {
    Route::get('/', [OptController::class, 'index'])->name('index');
    Route::get('/{id}', [OptController::class, 'show'])->name('show');
});

// Deteksi Routes
Route::prefix('deteksi')->name('deteksi.')->group(function () {
    Route::get('/', [DeteksiController::class, 'index'])->name('index');
    Route::post('/gejala', [DeteksiController::class, 'deteksiGejala'])->name('gejala');
    Route::post('/upload', [DeteksiController::class, 'uploadFoto'])->name('upload');
});

// Search
Route::get('/search', [HomeController::class, 'search'])->name('search');