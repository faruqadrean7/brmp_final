<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gejala extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'gejala';
    
    protected $fillable = [
        'bagian_tanaman',
        'deskripsi',
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    // Relasi ke Organisme Pengganggu Tanaman (OPT)
    public function organisme()
    {
        return $this->belongsToMany(OrgPenTan::class, 'penyakit_gejala', 'gejala_id', 'org_pen_tan_id');
    }
}
