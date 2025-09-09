{{-- resources/views/varietas/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Database Varietas')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="text-center">
                <h1 class="display-5 fw-bold text-primary">Database Varietas Kacang-Kacangan</h1>
                <p class="lead text-muted">Jelajahi koleksi lengkap varietas unggulan</p>
            </div>
        </div>
    </div>
    
    <!-- Navigation Cards -->
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <img src="https://images.unsplash.com/photo-1583258292688-d0213dc5fcec?w=300&h=200&fit=crop" 
                             alt="Kedelai" class="img-fluid rounded mb-3" style="height: 200px; object-fit: cover; width: 100%;">
                    </div>
                    <h4 class="card-title text-primary">Varietas Kedelai</h4>
                    <p class="card-text text-muted">Koleksi varietas kedelai unggulan dengan produktivitas tinggi dan tahan hama.</p>
                    <a href="{{ route('varietas.kedelai') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-seedling me-2"></i>Jelajahi Kedelai
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <img src="https://images.unsplash.com/photo-1589927986089-35812388d1ec?w=300&h=200&fit=crop" 
                             alt="Kacang Tanah" class="img-fluid rounded mb-3" style="height: 200px; object-fit: cover; width: 100%;">
                    </div>
                    <h4 class="card-title text-warning">Varietas Kacang Tanah</h4>
                    <p class="card-text text-muted">Varietas kacang tanah dengan kandungan minyak tinggi dan adaptasi luas.</p>
                    <a href="{{ route('varietas.kacang-tanah') }}" class="btn btn-warning btn-lg">
                        <i class="fas fa-seedling me-2"></i>Jelajahi Kacang Tanah
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <img src="https://images.unsplash.com/photo-1560114928-40f1f1eb26a0?w=300&h=200&fit=crop" 
                             alt="Kacang Hijau" class="img-fluid rounded mb-3" style="height: 200px; object-fit: cover; width: 100%;">
                    </div>
                    <h4 class="card-title text-info">Varietas Kacang Hijau</h4>
                    <p class="card-text text-muted">Varietas kacang hijau dengan protein tinggi dan umur genjah.</p>
                    <a href="{{ route('varietas.kacang-hijau') }}" class="btn btn-info btn-lg">
                        <i class="fas fa-seedling me-2"></i>Jelajahi Kacang Hijau
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <h3 class="text-success">50+</h3>
                            <p class="mb-0">Varietas Kedelai</p>
                        </div>
                        <div class="col-md-4">
                            <h3 class="text-warning">30+</h3>
                            <p class="mb-0">Varietas Kacang Tanah</p>
                        </div>
                        <div class="col-md-4">
                            <h3 class="text-info">25+</h3>
                            <p class="mb-0">Varietas Kacang Hijau</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
