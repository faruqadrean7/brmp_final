{{-- resources/views/deteksi/hasil.blade.php --}}
@extends('layouts.app')

@section('title', 'Hasil Deteksi')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('deteksi.index') }}">Deteksi</a></li>
                    <li class="breadcrumb-item active">Hasil</li>
                </ol>
            </nav>
            
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 text-success"><i class="fas fa-search me-2"></i>Hasil Deteksi</h1>
                    <p class="text-muted">Berdasarkan gejala yang dipilih</p>
                </div>
                <a href="{{ route('deteksi.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-redo me-2"></i>Deteksi Ulang
                </a>
            </div>
        </div>
    </div>
    
    @if($opts->count() > 0)
        <!-- Results -->
        <div class="row">
            @foreach($opts as $index => $opt)
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">{{ $opt->nama_opt }}</h5>
                                <div>
                                    @if($opt->jenis == 'hama')
                                        <span class="badge bg-danger">Hama</span>
                                    @elseif($opt->jenis == 'penyakit')
                                        <span class="badge bg-warning">Penyakit</span>
                                    @else
                                        <span class="badge bg-info">{{ ucfirst($opt->jenis) }}</span>
                                    @endif
                                    
                                    <!-- Confidence Score -->
                                    @php
                                        $confidence = round(($opt->gejala_count / count($gejalaIds)) * 100);
                                        $badgeClass = $confidence >= 80 ? 'bg-success' : ($confidence >= 60 ? 'bg-warning' : 'bg-secondary');
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $confidence }}% match</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            @if($opt->gambar)
                                <div class="text-center mb-3">
                                    <img src="{{ asset('storage/' . $opt->gambar) }}" 
                                         class="img-fluid rounded" alt="{{ $opt->nama_opt }}"
                                         style="height: 150px; object-fit: cover;">
                                </div>
                            @endif
                            
                            <!-- Matched Symptoms -->
                            <div class="mb-3">
                                <h6 class="text-primary">Gejala yang Cocok:</h6>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($opt->gejala->whereIn('id', $gejalaIds) as $gejala)
                                        <span class="badge bg-success small">{{ $gejala->bagian_tanaman }}</span>
                                    @endforeach
                                </div>
                            </div>
                            
                            <!-- Quick Control Info -->
                            @if($opt->pengendalian && $opt->pengendalian->count() > 0)
                                <div class="mb-3">
                                    <h6 class="text-success">Pengendalian Tersedia:</h6>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($opt->pengendalian->unique('jenis')->take(3) as $pengendalian)
                                            <span class="badge bg-outline-success small">{{ ucfirst($pengendalian->jenis) }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div class="card-footer bg-transparent border-0">
                            <a href="{{ route('opt.show', $opt->id) }}" class="btn btn-primary w-100">
                                <i class="fas fa-eye me-2"></i>Lihat Detail & Pengendalian
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Additional Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card bg-light border-0">
                    <div class="card-body text-center">
                        <h5 class="text-primary mb-3">Langkah Selanjutnya</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <i class="fas fa-seedling fa-2x text-success mb-2"></i>
                                    <h6>Pilih Varietas Tahan</h6>
                                    <a href="{{ route('varietas.index') }}" class="btn btn-success btn-sm">
                                        Lihat Varietas
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <i class="fas fa-phone fa-2x text-primary mb-2"></i>
                                    <h6>Konsultasi Ahli</h6>
                                    <button class="btn btn-primary btn-sm">
                                        Hubungi Penyuluh
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <i class="fas fa-share fa-2x text-info mb-2"></i>
                                    <h6>Bagikan Hasil</h6>
                                    <button class="btn btn-info btn-sm" onclick="shareResults()">
                                        Bagikan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    @else
        <!-- No Results -->
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                    <h4 class="text-muted">Tidak Ada Hasil yang Cocok</h4>
                    <p class="text-muted mb-4">Gejala yang dipilih tidak cocok dengan database OPT kami</p>
                    
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('deteksi.index') }}" class="btn btn-primary">
                            <i class="fas fa-redo me-2"></i>Coba Lagi
                        </a>
                        <a href="{{ route('opt.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-bug me-2"></i>Lihat Semua OPT
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
function shareResults() {
    const resultsText = 'Hasil deteksi hama/penyakit tanaman: ' + 
                       @json($opts->pluck('nama_opt')->implode(', '));
    
    if (navigator.share) {
        navigator.share({
            title: 'Hasil Deteksi OPT',
            text: resultsText,
            url: window.location.href
        });
    } else {
        navigator.clipboard.writeText(window.location.href + '\n\n' + resultsText).then(function() {
            alert('Hasil berhasil disalin ke clipboard!');
        });
    }
}
</script>
@endpush
@endsection
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 text-danger"><i class="fas fa-bug me-2"></i>Organisme Pengganggu Tanaman (OPT)</h1>
                    <p class="text-muted">{{ $opts->total() }} OPT ditemukan</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-filter me-2"></i>Filter OPT
                        <button class="btn btn-sm btn-outline-secondary float-end" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </h5>
                </div>
                <div class="collapse show" id="filterCollapse">
                    <div class="card-body">
                        <form method="GET">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Jenis OPT</label>
                                    <select class="form-select" name="jenis">
                                        <option value="">Semua Jenis</option>
                                        @foreach($jenisOpts as $jenis)
                                            <option value="{{ $jenis }}" {{ request('jenis') == $jenis ? 'selected' : '' }}>
                                                {{ ucfirst($jenis) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Cari Nama OPT</label>
                                    <input type="text" class="form-control" name="search" 
                                           value="{{ request('search') }}" placeholder="Masukkan nama OPT...">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Results Grid -->
    <div class="row">
        @forelse($opts as $opt)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="position-relative">
                        @if($opt->gambar)
                            <img src="{{ asset('storage/' . $opt->gambar) }}" class="card-img-top" alt="{{ $opt->nama_opt }}"
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-danger d-flex align-items-center justify-content-center text-white" style="height: 200px;">
                                <i class="fas fa-bug fa-3x"></i>
                            </div>
                        @endif
                        <div class="position-absolute top-0 end-0 m-2">
                            @if($opt->jenis == 'hama')
                                <span class="badge bg-danger">Hama</span>
                            @elseif($opt->jenis == 'penyakit')
                                <span class="badge bg-warning">Penyakit</span>
                            @else
                                <span class="badge bg-info">{{ ucfirst($opt->jenis) }}</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <h5 class="card-title">{{ $opt->nama_opt }}</h5>
                        <p class="text-muted small mb-3">{{ ucfirst($opt->jenis) }}</p>
                        
                        @if($opt->gejala && $opt->gejala->count() > 0)
                            <div class="mb-3">
                                <h6 class="small text-primary">Gejala Utama:</h6>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($opt->gejala->take(3) as $gejala)
                                        <span class="badge bg-light text-dark small">{{ $gejala->bagian_tanaman }}</span>
                                    @endforeach
                                    @if($opt->gejala->count() > 3)
                                        <span class="badge bg-secondary small">+{{ $opt->gejala->count() - 3 }} lainnya</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                        
                        @if($opt->pengendalian && $opt->pengendalian->count() > 0)
                            <div class="mb-3">
                                <small class="text-success">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    {{ $opt->pengendalian->count() }} metode pengendalian
                                </small>
                            </div>
                        @endif
                    </div>
                    
                    <div class="card-footer bg-transparent border-0">
                        <a href="{{ route('opt.show', $opt->id) }}" class="btn btn-danger w-100">
                            <i class="fas fa-eye me-2"></i>Detail Lengkap
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Tidak ada OPT yang ditemukan</h5>
                    <p class="text-muted">Coba ubah kriteria pencarian Anda</p>
                </div>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($opts->hasPages())
        <div class="row mt-4">
            <div class="col-12 d-flex justify-content-center">
                {{ $opts->withQueryString()->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
