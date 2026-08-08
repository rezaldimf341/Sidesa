<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesaProfil extends Model
{
    protected $fillable = [
        'nama_desa', 'kecamatan', 'kabupaten', 'provinsi', 'kepala_desa',
        'jabatan_kepala_desa', 'foto_kepala_desa', 'sambutan_kepala_desa',
        'alamat_kantor', 'no_telp', 'email', 'logo', 'foto_kantor',
        'sejarah', 'visi', 'misi',
        'batas_utara', 'batas_selatan', 'batas_timur', 'batas_barat',
        'luas_wilayah', 'jumlah_penduduk',
    ];

    public static function current(): self
    {
        return self::first() ?? self::create(['nama_desa' => 'Desa Pattirolokka']);
    }
}