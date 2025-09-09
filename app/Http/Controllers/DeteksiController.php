<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gejala;
use App\Models\Tanaman;
use App\Models\LaporanDeteksi;
use App\Models\OrgPenTan;

class DeteksiController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::with('organisme')->get()->groupBy('bagian_tanaman');
        $tanamans = Tanaman::all();
        
        return view('deteksi.index', compact('gejalas', 'tanamans'));
    }
    
    public function deteksiGejala(Request $request)
    {
        $gejalaIds = $request->input('gejala', []);
        
        if (empty($gejalaIds)) {
            return back()->with('error', 'Pilih minimal satu gejala');
        }
        
        // Get OPTs that have the selected symptoms
        $opts = OrgPenTan::whereHas('gejala', function($query) use ($gejalaIds) {
            $query->whereIn('gejala.id', $gejalaIds);
        })
        ->with(['gejala', 'pengendalian'])
        ->withCount(['gejala' => function($query) use ($gejalaIds) {
            $query->whereIn('gejala.id', $gejalaIds);
        }])
        ->orderBy('gejala_count', 'desc')
        ->get();
        
        return view('deteksi.hasil', compact('opts', 'gejalaIds'));
    }
    
    public function uploadFoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi' => 'nullable|string|max:500'
        ]);
        
        $fotoPath = $request->file('foto')->store('deteksi', 'public');
        
        // Here you would integrate with AI service
        // For now, we'll just save the report
        
        $laporan = LaporanDeteksi::create([
            'user_id' => auth()->id() ?? null,
            'tanaman_id' => $request->tanaman_id,
            'foto_path' => $fotoPath,
            'deskripsi' => $request->deskripsi,
            'status' => 'pending',
            'lokasi' => $request->lokasi
        ]);
        
        return redirect()->route('deteksi.index')
            ->with('success', 'Foto berhasil diupload. Hasil deteksi akan tersedia segera.');
    }
}