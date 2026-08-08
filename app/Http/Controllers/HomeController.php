<?php

namespace App\Http\Controllers;

use App\Models\Apbdes;
use App\Models\ApbdesDokumentasi;
use App\Models\Artikel;
use App\Models\DesaProfil;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $profil = DesaProfil::current();
        $artikelTerbaru = Artikel::published()->latest('tanggal_publish')->take(3)->get();

        $tahun = Apbdes::tahunTersedia()->first();
        $pendapatan = Apbdes::where('tahun_anggaran', $tahun)->where('jenis', 'pendapatan')->where('level', 1)->value('jumlah') ?? 0;
        $belanja = Apbdes::where('tahun_anggaran', $tahun)->where('jenis', 'belanja')->where('level', 1)->value('jumlah') ?? 0;

        return view('public.home', compact('profil', 'artikelTerbaru', 'tahun', 'pendapatan', 'belanja'));
    }

    public function profil()
    {
        $profil = DesaProfil::current();
        return view('public.profil', compact('profil'));
    }

    public function artikel()
    {
        $artikels = Artikel::published()->latest('tanggal_publish')->paginate(9);
        return view('public.artikel.index', compact('artikels'));
    }

    public function artikelShow(string $slug)
    {
        $artikel = Artikel::published()->where('slug', $slug)->firstOrFail();
        $artikel->increment('dilihat');
        $lainnya = Artikel::published()->where('id', '!=', $artikel->id)->latest('tanggal_publish')->take(3)->get();
        return view('public.artikel.show', compact('artikel', 'lainnya'));
    }

    public function apbdes(Request $request)
    {
        $tahunTersedia = Apbdes::tahunTersedia();
        $tahun = $request->get('tahun', $tahunTersedia->first());

        $pendapatanTotal = Apbdes::where('tahun_anggaran', $tahun)->where('jenis', 'pendapatan')->where('level', 1)->value('jumlah') ?? 0;
        $belanjaTotal = Apbdes::where('tahun_anggaran', $tahun)->where('jenis', 'belanja')->where('level', 1)->value('jumlah') ?? 0;
        $pembiayaanTotal = Apbdes::where('tahun_anggaran', $tahun)->where('jenis', 'pembiayaan')->where('level', 1)->value('jumlah') ?? 0;

        $rincianPendapatan = Apbdes::where('tahun_anggaran', $tahun)->where('jenis', 'pendapatan')->where('level', 2)->orderBy('urutan')->get(['uraian', 'jumlah']);
        $rincianBelanja = Apbdes::where('tahun_anggaran', $tahun)->where('jenis', 'belanja')->where('level', 2)->orderBy('urutan')->get(['uraian', 'jumlah']);

        // Struktur lengkap hierarkis untuk tabel (level1 + children rekursif)
        $strukturLengkap = Apbdes::where('tahun_anggaran', $tahun)->whereNull('parent_id')->orderBy('kode')->with('children.children')->get();

        return view('public.apbdes', compact(
            'tahun', 'tahunTersedia', 'pendapatanTotal', 'belanjaTotal', 'pembiayaanTotal',
            'rincianPendapatan', 'rincianBelanja', 'strukturLengkap'
        ));
    }

    public function dokumentasi(Request $request)
    {
        $tahunTersedia = Apbdes::tahunTersedia();
        $tahun = $request->get('tahun', $tahunTersedia->first());

        $dokumentasi = ApbdesDokumentasi::with('apbdes')->where('tahun_anggaran', $tahun)->orderByDesc('tanggal')->get();

        return view('public.dokumentasi', compact('dokumentasi', 'tahun', 'tahunTersedia'));
    }
}
