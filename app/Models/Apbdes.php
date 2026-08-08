<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apbdes extends Model
{
    protected $table = 'apbdes';

    protected $fillable = [
        'tahun_anggaran', 'kode', 'uraian', 'jumlah', 'keterangan',
        'jenis', 'level', 'parent_id', 'urutan',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
    ];

    public function parent()
    {
        return $this->belongsTo(Apbdes::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Apbdes::class, 'parent_id')->orderBy('urutan');
    }

    // Semua dokumentasi (RAB + realisasi) untuk item APBDes ini
    public function dokumentasi()
    {
        return $this->hasMany(ApbdesDokumentasi::class, 'apbdes_id');
    }

    // Khusus dokumen RAB (jenis = 'rab')
    public function rab()
    {
        return $this->hasMany(ApbdesDokumentasi::class, 'apbdes_id')->where('jenis', 'rab');
    }

    // Khusus dokumentasi realisasi (jenis = 'realisasi')
    public function realisasi()
    {
        return $this->hasMany(ApbdesDokumentasi::class, 'apbdes_id')->where('jenis', 'realisasi');
    }

    public static function tahunTersedia()
    {
        return self::select('tahun_anggaran')->distinct()->orderByDesc('tahun_anggaran')->pluck('tahun_anggaran');
    }
}