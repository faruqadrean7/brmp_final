<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrgPenTan;

class OptController extends Controller
{
    public function index(Request $request)
    {
        $query = OrgPenTan::with('gejala', 'pengendalian');
        
        if ($request->jenis) {
            $query->where('jenis', $request->jenis);
        }
        
        $opts = $query->paginate(12);
        $jenisOpts = OrgPenTan::distinct()->pluck('jenis');
        
        return view('opt.index', compact('opts', 'jenisOpts'));
    }
    
    public function show($id)
    {
        $opt = OrgPenTan::with([
            'gejala',
            'pengendalian.insektisida',
            'varietasKedelai',
            'varietasKacangTanah',
            'varietasKacangHijau'
        ])->findOrFail($id);
        
        return view('opt.detail', compact('opt'));
    }
}
