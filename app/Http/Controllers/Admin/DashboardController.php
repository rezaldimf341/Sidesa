<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apbdes;
use App\Models\Artikel;
use App\Models\ApbdesDokumentasi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tahunTersedia = Apbdes::tahunTersedia();
        $tahun = $request->get('tahun', $tahunTersedia->first() ?? now()->year);

        // Total per kategori utama (level 1)
        $pendapatanTotal = Apbdes::where('tahun_anggaran', $tahun)->where('jenis', 'pendapatan')->where('level', 1)->value('jumlah') ?? 0;
        $belanjaTotal = Apbdes::where('tahun_anggaran', $tahun)->where('jenis', 'belanja')->where('level', 1)->value('jumlah') ?? 0;
        $pembiayaanTotal = Apbdes::where('tahun_anggaran', $tahun)->where('jenis', 'pembiayaan')->where('level', 1)->value('jumlah') ?? 0;

        // Rincian pendapatan (level 2) untuk pie chart: DD, Bagi Hasil Pajak, PADes
        $rincianPendapatan = Apbdes::where('tahun_anggaran', $tahun)->where('jenis', 'pendapatan')->where('level', 2)->orderBy('urutan')->get(['uraian', 'jumlah']);

        // Rincian belanja per bidang (level 2) untuk bar chart
        $rincianBelanja = Apbdes::where('tahun_anggaran', $tahun)->where('jenis', 'belanja')->where('level', 2)->orderBy('urutan')->get(['uraian', 'jumlah']);

        // Tren pendapatan vs belanja antar tahun
        $tren = Apbdes::whereIn('tahun_anggaran', $tahunTersedia)->where('level', 1)->whereIn('jenis', ['pendapatan', 'belanja'])
            ->orderBy('tahun_anggaran')->get(['tahun_anggaran', 'jenis', 'jumlah'])
            ->groupBy('tahun_anggaran');

        $trenLabels = $tren->keys();
        $trenPendapatan = $trenLabels->map(fn($t) => optional($tren[$t]->firstWhere('jenis', 'pendapatan'))->jumlah ?? 0);
        $trenBelanja = $trenLabels->map(fn($t) => optional($tren[$t]->firstWhere('jenis', 'belanja'))->jumlah ?? 0);

        $totalArtikel = Artikel::count();
        $totalDokumentasi = ApbdesDokumentasi::count();

        return view('admin.dashboard', compact(
            'tahunTersedia', 'tahun', 'pendapatanTotal', 'belanjaTotal', 'pembiayaanTotal',
            'rincianPendapatan', 'rincianBelanja', 'trenLabels', 'trenPendapatan', 'trenBelanja',
            'totalArtikel', 'totalDokumentasi'
        ));
    }
}
