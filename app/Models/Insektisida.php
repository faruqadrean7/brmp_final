<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Insektisida extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'insektisida';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nama',
        'bahan_aktif',
        'sasaran',
    ];
public function pengendalian()
{
    return $this->belongsToMany(Pengendalian::class, 'pengendalian_insektisida_pivot', 'insektisida_id', 'pengendalian_id');
}

}