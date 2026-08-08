<?php

namespace Database\Seeders;

use App\Models\DesaProfil;
use Illuminate\Database\Seeder;

class DesaProfilSeeder extends Seeder
{
    public function run(): void
    {
        DesaProfil::create([
            'nama_desa' => 'Desa Pattirolokka',
            'kecamatan' => 'Keera',
            'kabupaten' => 'Wajo',
            'provinsi' => 'Sulawesi Selatan',
            'kepala_desa' => 'Wahyuddin',
            'alamat_kantor' => 'Kantor Desa Pattirolokka, Kec. Keera, Kab. Wajo',
            'sejarah' => 'Tuliskan sejarah Desa Pattirolokka di sini melalui menu Admin > Profil Desa.',
            'visi' => 'Terwujudnya Desa Pattirolokka yang maju, mandiri, dan sejahtera.',
            'misi' => "1. Meningkatkan tata kelola pemerintahan desa yang transparan dan akuntabel.\n2. Mendorong pembangunan infrastruktur desa yang merata.\n3. Meningkatkan kesejahteraan masyarakat melalui pemberdayaan ekonomi.",
        ]);
    }
}
