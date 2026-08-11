<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DesaProfil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    /**
     * Tampilkan form edit profil desa.
     * Route: GET /admin/profil -> name('admin.profil.edit')
     */
    public function edit()
    {
        $profil = DesaProfil::current();

        return view('admin.profil.edit', compact('profil'));
    }

    /**
     * Simpan perubahan profil desa.
     * Route: PUT /admin/profil -> name('admin.profil.update')
     */
    public function update(Request $request)
    {
        $profil = DesaProfil::current();

        $validated = $request->validate([
            // Informasi umum
            'nama_desa'             => ['required', 'string', 'max:255'],
            'kecamatan'             => ['nullable', 'string', 'max:255'],
            'kabupaten'             => ['nullable', 'string', 'max:255'],
            'provinsi'              => ['nullable', 'string', 'max:255'],
            'tahun_berdiri'         => ['nullable', 'integer', 'min:1800', 'max:' . date('Y')],
            'no_telp'               => ['nullable', 'string', 'max:30'],
            'email'                 => ['nullable', 'email', 'max:255'],
            'alamat_kantor'         => ['nullable', 'string', 'max:255'],

            // Data wilayah
            'dusun'                 => ['nullable', 'string'],
            'batas_utara'           => ['nullable', 'string', 'max:255'],
            'batas_selatan'         => ['nullable', 'string', 'max:255'],
            'batas_timur'           => ['nullable', 'string', 'max:255'],
            'batas_barat'           => ['nullable', 'string', 'max:255'],
            'luas_wilayah'          => ['nullable', 'string', 'max:100'],
            'jumlah_penduduk'       => ['nullable', 'integer', 'min:0'],

            // Peta desa
            'latitude'              => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'             => ['nullable', 'numeric', 'between:-180,180'],
            'peta_wilayah'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],

            // Sejarah, visi & misi
            'sejarah'               => ['nullable', 'string'],
            'visi'                  => ['nullable', 'string'],
            'misi'                  => ['nullable', 'string'],

            // Media
            'logo'                  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_kantor'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],

            // Kepala desa
            'kepala_desa'           => ['nullable', 'string', 'max:255'],
            'jabatan_kepala_desa'   => ['nullable', 'string', 'max:255'],
            'foto_kepala_desa'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sambutan_kepala_desa'  => ['nullable', 'string'],
        ]);

        // Upload file (kalau ada), hapus file lama supaya storage tidak menumpuk
        foreach (['logo', 'foto_kantor', 'foto_kepala_desa', 'peta_wilayah'] as $field) {
            if ($request->hasFile($field)) {
                if ($profil->{$field}) {
                    Storage::disk('public')->delete($profil->{$field});
                }
                $validated[$field] = $request->file($field)->store('profil', 'public');
            } else {
                // Jangan timpa path lama dengan null kalau user tidak upload file baru
                unset($validated[$field]);
            }
        }

        $profil->update($validated);

        return redirect()
            ->route('admin.profil.edit')
            ->with('success', 'Profil desa berhasil diperbarui.');
    }
}
