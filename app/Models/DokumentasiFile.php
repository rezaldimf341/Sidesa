<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DokumentasiFile extends Model
{
    use HasFactory;

    protected $table = 'dokumentasi_files';

    protected $fillable = [
        'dokumentasi_id',
        'file',
        'tipe',
    ];

    /**
     * Relasi ke ApbdesDokumentasi (parent)
     */
    public function dokumentasi(): BelongsTo
    {
        return $this->belongsTo(ApbdesDokumentasi::class, 'dokumentasi_id');
    }

    /**
     * Accessor: URL lengkap file
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->file);
    }

    /**
     * Accessor: Apakah file ini gambar?
     */
    public function getIsImageAttribute(): bool
    {
        return $this->tipe === 'gambar';
    }

    /**
     * Scope: hanya file gambar
     */
    public function scopeGambar($query)
    {
        return $query->where('tipe', 'gambar');
    }

    /**
     * Scope: hanya file dokumen (PDF)
     */
    public function scopeDokumen($query)
    {
        return $query->where('tipe', 'dokumen');
    }
}