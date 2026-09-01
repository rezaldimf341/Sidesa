<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Artikel extends Model
{
    protected $fillable = [
        'judul', 'slug', 'kategori', 'gambar', 'konten',
        'tanggal_publish', 'status', 'user_id', 'dilihat',
    ];

    protected $casts = [
        'tanggal_publish' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // === TAMBAHAN: relasi ke foto-foto tambahan ===
    public function gambarTambahan()
    {
        return $this->hasMany(ArtikelGambar::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public static function generateSlug(string $judul): string
    {
        $slug = Str::slug($judul);
        $original = $slug;
        $i = 1;
        while (self::where('slug', $slug)->exists()) {
            $slug = $original.'-'.$i++;
        }
        return $slug;
    }
}