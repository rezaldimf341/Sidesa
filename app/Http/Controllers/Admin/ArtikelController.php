<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\ArtikelGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtikelController extends Controller
{
    public function index()
    {
        $artikels = Artikel::latest()->paginate(10);
        return view('admin.artikel.index', compact('artikels'));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'konten' => 'required|string',
            'tanggal_publish' => 'nullable|date',
            'status' => 'required|in:draft,published',
            'gambar' => 'nullable|image|max:3072',
            'gambar_tambahan.*' => 'nullable|image|max:3072',
        ]);

        $data['slug'] = Artikel::generateSlug($data['judul']);
        $data['user_id'] = auth()->id();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        // Buang dulu supaya tidak ikut ke Artikel::create()
        unset($data['gambar_tambahan']);

        $artikel = Artikel::create($data);

        // Simpan foto-foto tambahan
        if ($request->hasFile('gambar_tambahan')) {
            foreach ($request->file('gambar_tambahan') as $foto) {
                $path = $foto->store('artikel/galeri', 'public');
                $artikel->gambarTambahan()->create(['path' => $path]);
            }
        }

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'konten' => 'required|string',
            'tanggal_publish' => 'nullable|date',
            'status' => 'required|in:draft,published',
            'gambar' => 'nullable|image|max:3072',
            'gambar_tambahan.*' => 'nullable|image|max:3072',
        ]);

        if ($data['judul'] !== $artikel->judul) {
            $data['slug'] = Artikel::generateSlug($data['judul']);
        }

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar) {
                Storage::disk('public')->delete($artikel->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        unset($data['gambar_tambahan']);

        $artikel->update($data);

        // Tambahkan foto baru ke galeri (foto lama tetap ada, tidak ditimpa)
        if ($request->hasFile('gambar_tambahan')) {
            foreach ($request->file('gambar_tambahan') as $foto) {
                $path = $foto->store('artikel/galeri', 'public');
                $artikel->gambarTambahan()->create(['path' => $path]);
            }
        }

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Artikel $artikel)
    {
        if ($artikel->gambar) {
            Storage::disk('public')->delete($artikel->gambar);
        }

        // Hapus semua file foto galeri fisik sebelum artikel dihapus
        foreach ($artikel->gambarTambahan as $foto) {
            Storage::disk('public')->delete($foto->path);
        }

        $artikel->delete(); // baris di tabel artikel_gambars ikut kehapus otomatis (onDelete cascade)

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }

    // Hapus satu foto galeri saja (dipanggil dari halaman edit)
    public function destroyGambar(ArtikelGambar $gambar)
    {
        Storage::disk('public')->delete($gambar->path);
        $gambar->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }
}