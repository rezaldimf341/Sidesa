<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apbdes;
use App\Models\ApbdesDokumentasi;
use App\Models\ApbdesDokumentasiFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApbdesDokumentasiController extends Controller
{
    /**
     * (Opsional) Halaman daftar semua dokumentasi, kalau butuh tampilan terpisah
     * di luar modal pada admin/apbdes/index.
     */
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', now()->year);

        $tahunTersedia = ApbdesDokumentasi::select('tahun_anggaran')
            ->distinct()->orderByDesc('tahun_anggaran')->pluck('tahun_anggaran');

        $dokumentasi = ApbdesDokumentasi::with(['files', 'apbdes'])
            ->where('tahun_anggaran', $tahun)
            ->latest('tanggal')
            ->get();

        return view('admin.dokumentasi.index', compact('dokumentasi', 'tahun', 'tahunTersedia'));
    }

    /**
     * (Opsional) Form tambah dokumentasi lewat halaman terpisah (bukan modal).
     */
    public function create()
    {
        $apbdesItems = Apbdes::where('level', 3)->orderBy('kode')->get();

        return view('admin.dokumentasi.create', compact('apbdesItems'));
    }

    /**
     * Simpan entri dokumentasi baru (RAB atau Realisasi) beserta file-filenya.
     * apbdes_id dikirim lewat form (hidden input dari modal, atau dropdown dari halaman create).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'apbdes_id'   => ['required', 'exists:apbdes,id'],
            'jenis'       => ['required', 'in:rab,realisasi'],
            'judul'       => ['required', 'string', 'max:255'],
            'deskripsi'   => ['nullable', 'string'],
            'tanggal'     => ['nullable', 'date'],
            'files'       => ['required', 'array', 'min:1'],
            'files.*'     => ['file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'], // maks 5MB per file
        ]);

        $apbdes = Apbdes::findOrFail($validated['apbdes_id']);

        $dokumentasi = ApbdesDokumentasi::create([
            'apbdes_id'      => $apbdes->id,
            'jenis'          => $validated['jenis'],
            'tahun_anggaran' => $apbdes->tahun_anggaran,
            'judul'          => $validated['judul'],
            'deskripsi'      => $validated['deskripsi'] ?? null,
            'tanggal'        => $validated['tanggal'] ?? now(),
        ]);

        foreach ($request->file('files', []) as $uploaded) {
            $path = $uploaded->store('apbdes-dokumentasi', 'public');

            ApbdesDokumentasiFile::create([
                'dokumentasi_id' => $dokumentasi->id,
                'file'           => $path,
                'tipe'           => $uploaded->getClientOriginalExtension() === 'pdf' ? 'pdf' : 'gambar',
            ]);
        }

        return back()->with('success', 'Dokumentasi berhasil ditambahkan.');
    }

    /**
     * Hapus satu entri dokumentasi beserta seluruh file di dalamnya.
     */
    public function destroy(ApbdesDokumentasi $dokumentasi)
    {
        foreach ($dokumentasi->files as $file) {
            Storage::disk('public')->delete($file->file);
            $file->delete();
        }

        $dokumentasi->delete();

        return back()->with('success', 'Dokumentasi berhasil dihapus.');
    }

    /**
     * Hapus satu file saja, entri dokumentasinya tetap ada.
     * Route: dokumentasi/{dokumentasi}/file/{file}
     */
    public function destroyFile(ApbdesDokumentasi $dokumentasi, ApbdesDokumentasiFile $file)
    {
        Storage::disk('public')->delete($file->file);
        $file->delete();

        return back()->with('success', 'File berhasil dihapus.');
    }
}