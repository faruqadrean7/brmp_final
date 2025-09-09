{{-- resources/views/varietas/kedelai.blade.php --}}
@extends('layouts.app')

@section('title', 'Varietas Kedelai')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('varietas.index') }}">Varietas</a></li>
            <li class="breadcrumb-item"><a href="{{ route('varietas.' . $type) }}">{{ ucfirst(str_replace('-', ' ', $type)) }}</a></li>
            <li class="breadcrumb-item active">{{ $varietas->nama_varietas }}</li>
        </ol>
    </nav>
    
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-3">
                <h1 class="h2 mb-0 me-3">{{ $varietas->nama_varietas }}</h1>
                <span class="badge bg-primary fs-6">{{ $varietas->tahun }}</span>
            </div>
            <p class="text-muted">{{ $varietas->galur }} • {{ $varietas->asal }}</p>
        </div>
        <div class="col-lg-4 text-end">
            <button class="btn btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Cetak
            </button>
            <button class="btn btn-primary" onclick="shareVarietas()">
                <i class="fas fa-share me-2"></i>Bagikan
            </button>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="row">
        <!-- Image & Basic Info -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    @if($varietas->gambar)
                        <img src="{{ asset('storage/' . $varietas->gambar) }}" 
                             class="img-fluid w-100 rounded-top" alt="{{ $varietas->nama_varietas }}"
                             style="height: 300px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded-top" style="height: 300px;">
                            <i class="fas fa-seedling fa-4x text-muted"></i>
                        </div>
                    @endif
                    
                    <div class="p-3">
                        <h6 class="text-primary mb-3">Informasi Dasar</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted">SK Mentan</td>
                                <td><strong>{{ $varietas->sk ?? 'N/A' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Galur</td>
                                <td><strong>{{ $varietas->galur ?? 'N/A' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Asal</td>
                                <td><strong>{{ $varietas->asal ?? 'N/A' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Pengenal</td>
                                <td><strong>{{ $varietas->pengenal ?? 'N/A' }}</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Detailed Information -->
        <div class="col-lg-8">
            <!-- Production & Quality -->
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Produktivitas & Kualitas</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="text-center p-3 bg-light rounded">
                                <h3 class="text-success mb-1">{{ $varietas->potensi_hasil }} t/ha</h3>
                                <small class="text-muted">Potensi Hasil</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-center p-3 bg-light rounded">
                                <h3 class="text-primary mb-1">{{ $varietas->rata_hasil }} t/ha</h3>
                                <small class="text-muted">Rata-rata Hasil</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="fw-bold text-primary">{{ $varietas->kadar_protein }}%</div>
                                <small class="text-muted">Protein</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="fw-bold text-warning">{{ $varietas->kadar_lemak }}%</div>
                                <small class="text-muted">Lemak</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="fw-bold text-info">{{ $varietas->bobot }} g</div>
                                <small class="text-muted">Bobot 100 Biji</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="fw-bold text-secondary">{{ $varietas->warna_biji }}</div>
                                <small class="text-muted">Warna Biji</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Growth Characteristics -->
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Karakteristik Pertumbuhan</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded p-2 me-3">
                                    <i class="fas fa-flower text-white"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $varietas->umur_berbunga }} hari</div>
                                    <small class="text-muted">Umur Berbunga</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-success rounded p-2 me-3">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $varietas->umur_masak }} hari</div>
                                    <small class="text-muted">Umur Masak</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-info rounded p-2 me-3">
                                    <i class="fas fa-arrows-alt-v text-white"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $varietas->tinggi_tanaman }} cm</div>
                                    <small class="text-muted">Tinggi Tanaman</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Disease Resistance -->
            @if($varietas->organisme || isset($varietas->resistensiOpt))
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Ketahanan Terhadap OPT</h5>
                    </div>
                    <div class="card-body">
                        @if($varietas->organisme)
                            <div class="mb-3">
                                <h6 class="text-success">Organisme Utama</h6>
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-success me-2">{{ $varietas->organisme->nama_opt }}</span>
                                    <small class="text-muted">{{ $varietas->organisme->jenis }}</small>
                                </div>
                            </div>
                        @endif
                        
                        @if(isset($varietas->resistensiOpt) && $varietas->resistensiOpt->count() > 0)
                            <div>
                                <h6 class="text-primary">Resistensi Tambahan</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($varietas->resistensiOpt as $opt)
                                        <span class="badge bg-primary">
                                            {{ $opt->nama_opt }}
                                            @if($opt->pivot->tingkat_resistensi)
                                                ({{ $opt->pivot->tingkat_resistensi }})
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
            
            <!-- Distribution Map -->
            @if(isset($varietas->komoditas) && $varietas->komoditas->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Persebaran Wilayah</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Varietas ini ditanam di {{ $varietas->komoditas->count() }} lokasi:</p>
                        <div class="row g-2">
                            @foreach($varietas->komoditas->take(6) as $komoditas)
                                @foreach($komoditas->kecamatan->take(2) as $kecamatan)
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center p-2 bg-light rounded">
                                            <i class="fas fa-map-pin text-primary me-2"></i>
                                            <div>
                                                <div class="fw-bold small">{{ $kecamatan->nama_kecamatan }}</div>
                                                <small class="text-muted">
                                                    {{ $kecamatan->kabupaten->nama_kabupaten }}, 
                                                    {{ $kecamatan->kabupaten->provinsi->nama_provinsi }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                        
                        @if($varietas->komoditas->sum(function($k) { return $k->kecamatan->count(); }) > 6)
                            <div class="text-center mt-3">
                                <a href="{{ route('peta') }}?varietas={{ $varietas->id }}" class="btn btn-outline-primary">
                                    <i class="fas fa-map me-2"></i>Lihat Semua di Peta
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Additional Info -->
    @if($varietas->inventor)
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-user-tie me-2"></i>Informasi Peneliti</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0"><strong>Inventor:</strong> {{ $varietas->inventor }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
function shareVarietas() {
    if (navigator.share) {
        navigator.share({
            title: '{{ $varietas->nama_varietas }}',
            text: 'Varietas {{ $type }} dengan potensi hasil {{ $varietas->potensi_hasil }} t/ha',
            url: window.location.href
        });
    } else {
        // Fallback - copy to clipboard
        navigator.clipboard.writeText(window.location.href).then(function() {
            alert('Link berhasil disalin ke clipboard!');
        });
    }
}
</script>
@endpush
@endsection.index') }}">Varietas</a></li>
                    <li class="breadcrumb-item active">Kedelai</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 text-success"><i class="fas fa-seedling me-2"></i>Varietas Kedelai</h1>
                    <p class="text-muted">{{ $varietas->total() }} varietas ditemukan</p>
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
                        <i class="fas fa-filter me-2"></i>Filter Pencarian
                        <button class="btn btn-sm btn-outline-secondary float-end" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </h5>
                </div>
                <div class="collapse" id="filterCollapse">
                    <div class="card-body">
                        <form method="GET" id="filterForm">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Tahun</label>
                                    <select class="form-select" name="tahun">
                                        <option value="">Semua Tahun</option>
                                        @foreach($tahunList as $tahun)
                                            <option value="{{ $tahun }}" {{ request('tahun') == $tahun ? 'selected' : '' }}>
                                                {{ $tahun }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Min Potensi Hasil (ton/ha)</label>
                                    <input type="number" class="form-control" name="min_hasil" 
                                           value="{{ request('min_hasil') }}" step="0.1" placeholder="0">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Max Potensi Hasil (ton/ha)</label>
                                    <input type="number" class="form-control" name="max_hasil" 
                                           value="{{ request('max_hasil') }}" step="0.1" placeholder="10">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Umur Masak (hari)</label>
                                    <select class="form-select" name="umur_masak">
                                        <option value="">Semua</option>
                                        <option value="genjah" {{ request('umur_masak') == 'genjah' ? 'selected' : '' }}>Genjah (&lt;80)</option>
                                        <option value="sedang" {{ request('umur_masak') == 'sedang' ? 'selected' : '' }}>Sedang (80-90)</option>
                                        <option value="dalam" {{ request('umur_masak') == 'dalam' ? 'selected' : '' }}>Dalam (&gt;90)</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search me-2"></i>Terapkan Filter
                                    </button>
                                    <a href="{{ route('varietas.kedelai') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-undo me-2"></i>Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Results -->
    <div class="row">
        @forelse($varietas as $item)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card varietas-card h-100 border-0 shadow-sm">
                    <div class="position-relative">
                        @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->nama_varietas }}">
                        @else
                            <div class="bg-success d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-seedling fa-3x text-white"></i>
                            </div>
                        @endif
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-success">{{ $item->tahun }}</span>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <h5 class="card-title text-success">{{ $item->nama_varietas }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($item->asal, 100) }}</p>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <small class="text-muted">Potensi Hasil</small>
                                <div class="fw-bold">{{ $item->potensi_hasil }} t/ha</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Umur Masak</small>
                                <div class="fw-bold">{{ $item->umur_masak }} hari</div>
                            </div>
                        </div>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <small class="text-muted">Protein</small>
                                <div class="fw-bold">{{ $item->kadar_protein }}%</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Lemak</small>
                                <div class="fw-bold">{{ $item->kadar_lemak }}%</div>
                            </div>
                        </div>
                        
                        @if($item->organisme)
                            <div class="mb-3">
                                <small class="text-muted d-block">Tahan terhadap:</small>
                                <span class="badge badge-custom">{{ $item->organisme->nama_opt }}</span>
                            </div>
                        @endif
                    </div>
                    
                    <div class="card-footer bg-transparent border-0">
                        <a href="{{ route('varietas.show', ['type' => 'kedelai', 'id' => $item->id]) }}" 
                           class="btn btn-success w-100">
                            <i class="fas fa-eye me-2"></i>Detail Lengkap
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Tidak ada varietas yang ditemukan</h5>
                    <p class="text-muted">Coba ubah kriteria pencarian Anda</p>
                </div>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($varietas->hasPages())
        <div class="row mt-4">
            <div class="col-12 d-flex justify-content-center">
                {{ $varietas->withQueryString()->links() }}
            </div>
        </div>
    @endif
</div>
@endsection