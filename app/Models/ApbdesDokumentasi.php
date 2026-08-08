<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApbdesDokumentasi extends Model
{
    protected $table = 'apbdes_dokumentasis';

    protected $fillable = [
        'apbdes_id',
        'jenis',           // 'rab' atau 'realisasi'
        'tahun_anggaran',
        'judul',
        'deskripsi',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function apbdes(): BelongsTo
    {
        return $this->belongsTo(Apbdes::class, 'apbdes_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(ApbdesDokumentasiFile::class, 'dokumentasi_id');
    }

    public function scopeRab($query)
    {
        return $query->where('jenis', 'rab');
    }

    public function scopeRealisasi($query)
    {
        return $query->where('jenis', 'realisasi');
    }
}