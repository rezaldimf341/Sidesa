<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

class ArtikelController extends Controller
{
    public function index()
    {
        $artikels = Artikel::published()
            ->latest('tanggal_publish')
            ->paginate(9);

        return view('public.artikel.index', compact('artikels'));   // <-- tambahkan "public."
    }

    public function show($slug)
    {
        $artikel = Artikel::published()
            ->where('slug', $slug)
            ->with('gambarTambahan')
            ->firstOrFail();

        $artikel->increment('dilihat');

        $lainnya = Artikel::published()
            ->where('id', '!=', $artikel->id)
            ->latest('tanggal_publish')
            ->take(5)
            ->get();

        return view('public.artikel.show', compact('artikel', 'lainnya'));   // <-- tambahkan "public."
    }
}