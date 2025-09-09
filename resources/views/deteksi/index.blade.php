@extends('layouts.app')

@section('styles')
<style>
    .symptoms-section { background: #f8f9fa; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
    .results-section { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .plant-part { margin-bottom: 20px; }
    .symptom-item { padding: 10px; margin: 5px 0; border: 1px solid #dee2e6; border-radius: 5px; background: white; }
    .result-item { border: 1px solid #dee2e6; border-radius: 8px; padding: 15px; margin-bottom: 15px; }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Deteksi Hama dan Penyakit</h2>
        </div>
    </div>
    <div class="row">
        <div class="col-md-5">
            <div class="symptoms-section">
                <h4 class="mb-4">Pilih Gejala yang Diamati</h4>
                <form id="detectionForm">
                    @php
                        $groupedGejala = $gejala->groupBy('bagian_tanaman');
                    @endphp
                    @forelse($groupedGejala as $bagian => $gejalaList)
                        <div class="plant-part">
                            <h5>{{ ucfirst($bagian ?: 'Umum') }}</h5>
                            @foreach($gejalaList as $g)
                                <div class="symptom-item">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               name="gejala[]" value="{{ $g->id }}" 
                                               id="gejala{{ $g->id }}">
                                        <label class="form-check-label" for="gejala{{ $g->id }}">
                                            {{ $g->deskripsi }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @empty
                        <div class="alert alert-info">
                            Belum ada data gejala yang tersedia.
                        </div>
                    @endforelse
                    <button type="submit" class="btn btn-primary w-100 mt-3">Diagnosa</button>
                </form>
            </div>
        </div>
        <div class="col-md-7">
            <div class="results-section">
                <h4>Hasil Diagnosa</h4>
                <div id="detectionResults" class="mt-3">
                    Pilih gejala yang teramati untuk memulai diagnosa
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const detectionForm = document.getElementById('detectionForm');
    const detectionResults = document.getElementById('detectionResults');

    detectionForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(detectionForm);
        const gejala = formData.getAll('gejala[]');

        try {
            const response = await fetch('/deteksi/diagnose', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ gejala }),
            });
            const results = await response.json();
            detectionResults.innerHTML = '';

            if (results.length === 0) {
                detectionResults.textContent = 'Tidak ada hasil diagnosa';
                return;
            }

            results.forEach(result => {
                const div = document.createElement('div');
                div.className = 'result-item';
                div.textContent = `${result.nama_penyakit} - Kemiripan: ${result.similarity}%`;
                detectionResults.appendChild(div);
            });
        } catch (error) {
            console.error('Error diagnosing:', error);
            detectionResults.textContent = 'Terjadi kesalahan saat diagnosa';
        }
    });
});
</script>
@endsection