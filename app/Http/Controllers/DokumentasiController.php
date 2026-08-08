<?php

namespace App\Http\Controllers;

use App\Models\Apbdes;
use App\Models\ApbdesDokumentasi;
use Illuminate\Http\Request;

class DokumentasiController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', now()->year);
        $apbdesId = $request->get('apbdes_id');

        $tahunTersedia = ApbdesDokumentasi::select('tahun_anggaran')
            ->distinct()
            ->orderByDesc('tahun_anggaran')
            ->pluck('tahun_anggaran');

        $itemTerpilih = null;
        $rab = collect();

        if ($apbdesId) {
            $itemTerpilih = Apbdes::find($apbdesId);

            $rab = ApbdesDokumentasi::with('files')
                ->where('apbdes_id', $apbdesId)
                ->rab()
                ->get();
        }

        $dokumentasi = ApbdesDokumentasi::with(['files', 'apbdes'])
            ->realisasi()
            ->where('tahun_anggaran', $tahun)
            ->when($apbdesId, fn ($q) => $q->where('apbdes_id', $apbdesId))
            ->latest('tanggal')
            ->get();

        return view('public.dokumentasi', compact(
            'tahun', 'tahunTersedia', 'dokumentasi', 'rab', 'itemTerpilih', 'apbdesId'
        ));
    }
}