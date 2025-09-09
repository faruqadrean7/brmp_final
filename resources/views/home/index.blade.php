{{-- resources/views/home/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Sistem Informasi Komoditas Kacang-Kacangan</h1>
                <p class="lead mb-4">Platform terpadu untuk informasi persebaran, varietas unggulan, dan pengendalian hama penyakit komoditas kedelai, kacang tanah, dan kacang hijau di Indonesia.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('peta') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-map me-2"></i>Jelajahi Peta
                    </a>
                    <a href="{{ route('varietas.index') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-seedling me-2"></i>Lihat Varietas
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?w=500&h=400&fit=crop" 
                     alt="Tanaman Kacang" class="img-fluid rounded-3 shadow">
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fas fa-map-marked-alt fa-3x"></i>
                    <h3 class="h2 text-primary">{{ $stats['total_provinsi'] }}</h3>
                    <p class="mb-0">Provinsi</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fas fa-city fa-3x"></i>
                    <h3 class="h2 text-primary">{{ $stats['total_kabupaten'] }}</h3>
                    <p class="mb-0">Kabupaten</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="fas fa-home fa-3x"></i>
                    <h3 class="h2 text-primary">{{ $stats['total_kecamatan'] }}</h3>
                    <p class="mb-0">Kecamatan</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold text-primary">Fitur Utama</h2>
                <p class="lead text-muted">Akses informasi lengkap tentang komoditas kacang-kacangan</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <i class="fas fa-map fa-3x text-primary mb-3"></i>
                    <h5>Peta Interaktif</h5>
                    <p class="text-muted">Jelajahi persebaran komoditas di seluruh Indonesia dengan filter berdasarkan wilayah</p>
                    <a href="{{ route('peta') }}" class="btn btn-primary">Buka Peta</a>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <i class="fas fa-seedling fa-3x text-primary mb-3"></i>
                    <h5>Database Varietas</h5>
                    <p class="text-muted">Informasi lengkap varietas unggulan beserta karakteristik dan rekomendasi</p>
                    <a href="{{ route('varietas.index') }}" class="btn btn-primary">Lihat Varietas</a>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <i class="fas fa-bug fa-3x text-primary mb-3"></i>
                    <h5>Hama & Penyakit</h5>
                    <p class="text-muted">Identifikasi dan pengendalian organisme pengganggu tanaman</p>
                    <a href="{{ route('opt.index') }}" class="btn btn-primary">Pelajari OPT</a>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <i class="fas fa-search fa-3x text-primary mb-3"></i>
                    <h5>Deteksi Penyakit</h5>
                    <p class="text-muted">Tools deteksi penyakit tanaman berdasarkan gejala atau foto</p>
                    <a href="{{ route('deteksi.index') }}" class="btn btn-primary">Mulai Deteksi</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Updates Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="display-6 fw-bold text-primary">Informasi Terkini</h2>
                <p class="lead text-muted">Update terbaru dari sistem</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-seedling text-primary me-3"></i>
                            <small class="text-muted">Varietas Baru</small>
                        </div>
                        <h5 class="card-title">Varietas Kedelai Unggulan 2024</h5>
                        <p class="card-text">Ditemukan 5 varietas kedelai baru dengan produktivitas tinggi dan tahan hama.</p>
                        <a href="{{ route('varietas.kedelai') }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-map text-primary me-3"></i>
                            <small class="text-muted">Data Wilayah</small>
                        </div>
                        <h5 class="card-title">Pemetaan Area Tanam</h5>
                        <p class="card-text">Data terbaru persebaran area tanam kacang-kacangan di 5 provinsi baru.</p>
                        <a href="{{ route('peta') }}" class="btn btn-outline-primary btn-sm">Lihat Peta</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-bug text-primary me-3"></i>
                            <small class="text-muted">OPT Alert</small>
                        </div>
                        <h5 class="card-title">Waspada Hama Penggerek Polong</h5>
                        <p class="card-text">Peningkatan serangan hama penggerek polong dilaporkan di beberapa daerah.</p>
                        <a href="{{ route('opt.index') }}" class="btn btn-outline-primary btn-sm">Info Lengkap</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection