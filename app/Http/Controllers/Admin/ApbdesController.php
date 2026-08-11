<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ApbdesExport;
use App\Http\Controllers\Controller;
use App\Models\Apbdes;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Smalot\PdfParser\Parser as PdfParser;
use PhpOffice\PhpWord\IOFactory as WordFactory;

class ApbdesController extends Controller
{
    public function index(Request $request)
    {
        $tahunTersedia = Apbdes::tahunTersedia();
        $tahun = $request->get('tahun', $tahunTersedia->first());

        $items = Apbdes::where('tahun_anggaran', $tahun)
            ->orderBy('kode')
            ->get();

        return view('admin.apbdes.index', compact('items', 'tahun', 'tahunTersedia'));
    }

    public function create()
    {
        $induk = Apbdes::orderBy('kode')->get();
        return view('admin.apbdes.create', compact('induk'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tahun_anggaran' => 'required|integer',
            'kode'           => [
                'required', 'string', 'max:20',
                // Kode boleh sama di tahun berbeda, tapi tidak boleh dobel di tahun yang sama
                Rule::unique('apbdes', 'kode')->where(
                    fn ($query) => $query->where('tahun_anggaran', $request->input('tahun_anggaran'))
                ),
            ],
            'uraian'         => 'required|string|max:255',
            'jumlah'         => 'required|numeric',
            'keterangan'     => 'nullable|string|max:255',
            'jenis'          => 'required|in:pendapatan,belanja,pembiayaan',
            'level'          => 'required|integer|min:1|max:3',
            'parent_id'      => 'nullable|exists:apbdes,id',
            'urutan'         => 'nullable|integer',
        ], [
            'kode.unique' => 'Maaf, kode :input sudah ada pada tahun anggaran ini. Data gagal disimpan.',
        ]);

        try {
            Apbdes::create($data);
        } catch (\Illuminate\Database\QueryException $e) {
            // Jaring pengaman terakhir kalau ada input bersamaan (race condition) yang lolos dari validasi di atas
            return back()->withInput()->withErrors([
                'kode' => 'Maaf, kode data sudah ada. Gagal menginput data.',
            ]);
        }

        return redirect()->route('admin.apbdes.index', ['tahun' => $data['tahun_anggaran']])
            ->with('success', 'Data APBDes berhasil ditambahkan.');
    }

    /**
     * Fitur Import dari Excel, PDF, dan Word
     * Dipanggil dari tombol "Impor Data" baik di halaman index maupun create.
     */
    public function import(Request $request)
    {
        $request->validate([
            'tahun_anggaran' => 'required|integer',
            'file_apbdes'    => 'required|mimes:xlsx,xls,csv,pdf,doc,docx|max:10240',
        ], [
            'file_apbdes.mimes' => 'Format berkas harus salah satu dari: xlsx, xls, csv, pdf, doc, docx.',
            'file_apbdes.max'   => 'Ukuran berkas maksimal 10MB.',
        ]);

        $tahun = (int) $request->input('tahun_anggaran');
        $file  = $request->file('file_apbdes');
        $ext   = strtolower($file->getClientOriginalExtension());

        try {
            $jumlahBaris = match (true) {
                in_array($ext, ['xlsx', 'xls', 'csv']) => $this->importFromExcel($file, $tahun),
                $ext === 'pdf'                          => $this->importFromPdf($file, $tahun),
                in_array($ext, ['doc', 'docx'])          => $this->importFromWord($file, $tahun),
                default                                  => 0,
            };

            if ($jumlahBaris === 0) {
                return back()->withInput()->with('error',
                    'Berkas berhasil dibaca, tetapi tidak ada baris data yang cocok dengan format yang diharapkan (Kode, Uraian, Jumlah).'
                )->with('error_modal', 'modalImportApbdes');
            }

            return redirect()->route('admin.apbdes.index', ['tahun' => $tahun])
                ->with('success', "Berhasil mengimpor {$jumlahBaris} baris data APBDes dari berkas .{$ext}.");

        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Gagal memproses berkas: ' . $e->getMessage())
                ->with('error_modal', 'modalImportApbdes');
        }
    }

    /**
     * Deteksi jenis (pendapatan/belanja/pembiayaan) secara lebih fleksibel.
     * Menangani nilai seperti "Pendapatan Desa", "Pendapatan Asli Desa",
     * "Belanja Tak Terduga", "Dana Desa" (masuk pendapatan), dsb — bukan
     * hanya string persis "pendapatan"/"belanja"/"pembiayaan".
     */
    private function detectJenis(string $raw): string
    {
        $raw = strtolower(trim($raw));

        if ($raw === '') {
            return 'belanja';
        }

        if (str_contains($raw, 'pendapatan') || str_contains($raw, 'dana desa') || str_contains($raw, 'bagi hasil')) {
            return 'pendapatan';
        }

        if (str_contains($raw, 'pembiayaan') || str_contains($raw, 'biaya')) {
            return 'pembiayaan';
        }

        if (str_contains($raw, 'belanja')) {
            return 'belanja';
        }

        return 'belanja'; // fallback terakhir kalau benar-benar tidak dikenali
    }

    /**
     * Helper 1: Import dari Excel / CSV
     * Kolom yang diharapkan: Kode | Uraian | Jumlah | Jenis | Level | Keterangan
     *
     * Catatan perbaikan:
     * - Baris kategori/header (mis. "PENDAPATAN DESA", "Dana Desa") yang di
     *   kolom Kode-nya kosong TIDAK lagi dilewati begitu saja — akan diberi
     *   kode otomatis (AUTO-<tahun>-<n>) supaya tetap masuk sebagai baris level 1.
     * - Kolom Jenis dibaca dengan pencocokan fleksibel lewat detectJenis().
     */
    private function importFromExcel($file, $tahun): int
    {
        $rows = Excel::toArray([], $file)[0] ?? [];

        $count     = 0;
        $autoIndex = 0;

        DB::transaction(function () use ($rows, $tahun, &$count, &$autoIndex) {
            foreach ($rows as $i => $row) {
                // Lewati baris yang benar-benar kosong semua kolomnya
                if (empty(array_filter($row))) continue;

                $kode   = trim((string) ($row[0] ?? ''));
                $uraian = trim((string) ($row[1] ?? ''));

                // Lewati baris judul tabel ("Kode | Uraian | Jumlah | ...")
                if ($i === 0 && strtolower($kode) === 'kode') continue;

                // Baris kategori/header tanpa kode -> tetap diimpor sebagai level 1
                if ($kode === '') {
                    if ($uraian === '') continue; // benar-benar kosong, baru dilewati
                    $autoIndex++;
                    $kode = 'AUTO-' . $tahun . '-' . $autoIndex;
                }

                $jenisMentah = trim((string) ($row[3] ?? $uraian));
                $jenis       = $this->detectJenis($jenisMentah);

                Apbdes::updateOrCreate(
                    ['tahun_anggaran' => $tahun, 'kode' => $kode],
                    [
                        'uraian'     => $uraian ?: '-',
                        'jumlah'     => $this->cleanNumber($row[2] ?? 0),
                        'jenis'      => $jenis,
                        'level'      => max(1, min(3, intval($row[4] ?? 1))),
                        'keterangan' => trim((string) ($row[5] ?? '')) ?: null,
                    ]
                );
                $count++;
            }
        });

        return $count;
    }

    /**
     * Helper 2: Import dari PDF
     * Mendukung dua pola baris:
     *  1) Baris rincian angka: "5.1.13 Belanja Pegawai 15.000.000"
     *  2) Baris judul kategori tanpa kode angka: "PENDAPATAN DESA" — akan
     *     diberi kode otomatis dan dimasukkan sebagai level 1, jumlah 0.
     */
    private function importFromPdf($file, $tahun): int
    {
        $parser = new PdfParser();
        $pdf    = $parser->parseFile($file->getPathname());
        $text   = $pdf->getText();

        $lines     = preg_split('/\r\n|\r|\n/', $text);
        $count     = 0;
        $autoIndex = 0;

        DB::transaction(function () use ($lines, $tahun, &$count, &$autoIndex) {
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '') continue;

                // Pola 1: [Kode angka bertitik] [Uraian] [Nominal]
                if (preg_match('/^([\d]+(?:\.[\d]+)*)\s+(.+?)\s+([\d.,]+)$/', $line, $matches)) {
                    $kode = $matches[1];

                    Apbdes::updateOrCreate(
                        ['tahun_anggaran' => $tahun, 'kode' => $kode],
                        [
                            'uraian' => trim($matches[2]),
                            'jumlah' => $this->cleanNumber($matches[3]),
                            'jenis'  => $this->detectJenis($matches[2]),
                            'level'  => substr_count($kode, '.') + 1 > 3 ? 3 : substr_count($kode, '.') + 1,
                        ]
                    );
                    $count++;
                    continue;
                }

                // Pola 2: baris judul kategori tanpa kode angka, mis. "PENDAPATAN DESA"
                if (preg_match('/^[A-Za-z .\-\/]{4,}$/', $line) && mb_strlen($line) < 80) {
                    $autoIndex++;
                    $kode = 'AUTO-' . $tahun . '-' . $autoIndex;

                    Apbdes::updateOrCreate(
                        ['tahun_anggaran' => $tahun, 'kode' => $kode],
                        [
                            'uraian' => $line,
                            'jumlah' => 0,
                            'jenis'  => $this->detectJenis($line),
                            'level'  => 1,
                        ]
                    );
                    $count++;
                }
            }
        });

        return $count;
    }

    /**
     * Helper 3: Import dari Word (.doc/.docx)
     * Membaca tabel pertama di dalam dokumen: Kode | Uraian | Jumlah
     */
    private function importFromWord($file, $tahun): int
    {
        $phpWord   = WordFactory::load($file->getPathname());
        $count     = 0;
        $autoIndex = 0;

        DB::transaction(function () use ($phpWord, $tahun, &$count, &$autoIndex) {
            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    // Membaca jika dalam bentuk tabel di Word
                    if (method_exists($element, 'getRows')) {
                        foreach ($element->getRows() as $rowIndex => $row) {
                            if ($rowIndex === 0) continue; // Skip header tabel

                            $cells = $row->getCells();
                            if (count($cells) >= 3) {
                                $kode   = trim($cells[0]->getText());
                                $uraian = trim($cells[1]->getText());
                                $jumlah = trim($cells[2]->getText());

                                if ($kode === '') {
                                    if ($uraian === '') continue;
                                    $autoIndex++;
                                    $kode = 'AUTO-' . $tahun . '-' . $autoIndex;
                                }

                                Apbdes::updateOrCreate(
                                    ['tahun_anggaran' => $tahun, 'kode' => $kode],
                                    [
                                        'uraian' => $uraian,
                                        'jumlah' => $this->cleanNumber($jumlah),
                                        'jenis'  => $this->detectJenis($uraian),
                                        'level'  => $jumlah === '' ? 1 : 3,
                                    ]
                                );
                                $count++;
                            }
                        }
                    }
                }
            }
        });

        return $count;
    }

    /**
     * Bersihkan string angka dari format ribuan/rupiah, contoh: "Rp 15.000.000,50" -> 15000000.50
     */
    private function cleanNumber($value): float
    {
        $value = trim((string) $value);
        $value = preg_replace('/[^0-9.,\-]/', '', $value);

        // Jika format Indonesia (titik ribuan, koma desimal): 15.000.000,50
        if (preg_match('/^\d{1,3}(\.\d{3})*(,\d+)?$/', $value)) {
            $value = str_replace('.', '', $value);
            $value = str_replace(',', '.', $value);
        } else {
            // Format lain: buang koma sebagai pemisah ribuan
            $value = str_replace(',', '', $value);
        }

        return (float) $value;
    }

    public function edit(Apbdes $apbdes)
    {
        $induk = Apbdes::where('id', '!=', $apbdes->id)->orderBy('kode')->get();
        return view('admin.apbdes.edit', ['item' => $apbdes, 'induk' => $induk]);
    }

    public function update(Request $request, Apbdes $apbdes)
    {
        $data = $request->validate([
            'tahun_anggaran' => 'required|integer',
            'kode'           => [
                'required', 'string', 'max:20',
                Rule::unique('apbdes', 'kode')
                    ->where(fn ($query) => $query->where('tahun_anggaran', $request->input('tahun_anggaran')))
                    ->ignore($apbdes->id),
            ],
            'uraian'         => 'required|string|max:255',
            'jumlah'         => 'required|numeric',
            'keterangan'     => 'nullable|string|max:255',
            'jenis'          => 'required|in:pendapatan,belanja,pembiayaan',
            'level'          => 'required|integer|min:1|max:3',
            'parent_id'      => 'nullable|exists:apbdes,id',
            'urutan'         => 'nullable|integer',
        ], [
            'kode.unique' => 'Maaf, kode :input sudah ada pada tahun anggaran ini. Data gagal disimpan.',
        ]);

        try {
            $apbdes->update($data);
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withInput()->withErrors([
                'kode' => 'Maaf, kode data sudah ada. Gagal menginput data.',
            ]);
        }

        return redirect()->route('admin.apbdes.index', ['tahun' => $data['tahun_anggaran']])
            ->with('success', 'Data APBDes berhasil diperbarui.');
    }

    public function destroy(Apbdes $apbdes)
    {
        $tahun = $apbdes->tahun_anggaran;
        $apbdes->delete();

        return redirect()->route('admin.apbdes.index', ['tahun' => $tahun])
            ->with('success', 'Data APBDes berhasil dihapus.');
    }

    /**
     * Hapus SELURUH data APBDes untuk satu tahun anggaran sekaligus,
     * termasuk seluruh RAB/dokumentasi realisasi dan file fisiknya.
     * Dipanggil dari modal "Hapus Data per Tahun" di halaman index.
     */
    public function destroyByTahun(Request $request)
    {
        $request->validate([
            'tahun_pilih'      => 'required|integer',
            'konfirmasi_tahun' => 'required|integer',
        ], [], [
            'tahun_pilih'      => 'tahun yang dipilih',
            'konfirmasi_tahun' => 'konfirmasi tahun',
        ]);

        $tahun      = (int) $request->input('tahun_pilih');
        $konfirmasi = (int) $request->input('konfirmasi_tahun');

        // Konfirmasi ganda: tahun yang diketik ulang oleh user harus cocok dengan tahun yang dipilih
        if ($konfirmasi !== $tahun) {
            return back()->with('error', 'Konfirmasi tahun tidak cocok dengan tahun yang dipilih. Data batal dihapus.')
                ->with('error_modal', 'modalHapusTahun');
        }

        $items = Apbdes::with('dokumentasi.files')->where('tahun_anggaran', $tahun)->get();

        if ($items->isEmpty()) {
            return back()->with('error', "Tidak ada data APBDes untuk tahun {$tahun}.")
                ->with('error_modal', 'modalHapusTahun');
        }

        $jumlahItem = $items->count();

        DB::transaction(function () use ($items) {
            foreach ($items as $item) {
                foreach ($item->dokumentasi as $dok) {
                    foreach ($dok->files as $file) {
                        Storage::disk('public')->delete($file->file);
                        $file->delete();
                    }
                    $dok->delete();
                }
                $item->delete();
            }
        });

        $tahunTersisa = Apbdes::tahunTersedia()->first();

        return redirect()->route('admin.apbdes.index', ['tahun' => $tahunTersisa])
            ->with('success', "Seluruh data APBDes tahun {$tahun} ({$jumlahItem} baris) beserta RAB/dokumentasi terkait berhasil dihapus.");
    }

    /**
     * Ekspor seluruh data APBDes (untuk tahun yang sedang difilter) ke file Excel (.xlsx)
     */
    public function exportExcel(Request $request)
    {
        $tahun = $request->get('tahun', Apbdes::tahunTersedia()->first());

        $items = Apbdes::where('tahun_anggaran', $tahun)
            ->orderBy('kode')
            ->get();

        return Excel::download(new ApbdesExport($items, $tahun), "APBDes_{$tahun}.xlsx");
    }

    /**
     * Ekspor seluruh data APBDes (untuk tahun yang sedang difilter) ke file PDF
     */
    public function exportPdf(Request $request)
    {
        $tahun = $request->get('tahun', Apbdes::tahunTersedia()->first());

        $items = Apbdes::where('tahun_anggaran', $tahun)
            ->orderBy('kode')
            ->get();

        $pdf = Pdf::loadView('admin.apbdes.export_pdf', compact('items', 'tahun'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("APBDes_{$tahun}.pdf");
    }
}