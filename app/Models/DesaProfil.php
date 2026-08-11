<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesaProfil extends Model
{
    protected $table = 'desa_profils';

    protected $fillable = [
        'nama_desa', 'kecamatan', 'kabupaten', 'provinsi', 'tahun_berdiri',
        'no_telp', 'email', 'alamat_kantor',
        'dusun', 'batas_utara', 'batas_selatan', 'batas_timur', 'batas_barat',
        'luas_wilayah', 'jumlah_penduduk',
        'latitude', 'longitude', 'peta_wilayah',
        'sejarah', 'visi', 'misi',
        'logo', 'foto_kantor',
        'kepala_desa', 'jabatan_kepala_desa', 'foto_kepala_desa', 'sambutan_kepala_desa',
    ];

    protected $casts = [
        'latitude'        => 'float',
        'longitude'       => 'float',
        'tahun_berdiri'   => 'integer',
        'jumlah_penduduk' => 'integer',
    ];

    /**
     * Ambil satu-satunya baris profil desa (aplikasi ini single-tenant,
     * jadi selalu baris pertama). Kalau belum pernah diisi sama sekali,
     * buatkan baris kosong supaya $profil tidak pernah null di view.
     */
    public static function current(): self
    {
        return static::first() ?? static::create([
            'nama_desa' => 'Nama Desa',
        ]);
    }
}
