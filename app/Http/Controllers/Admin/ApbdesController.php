<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ApbdesExport;
use App\Exports\ApbdesTemplateExport;
use App\Http\Controllers\Controller;
use App\Models\Apbdes;
use App\Models\ApbdesDokumentasi;
use App\Models\ApbdesDokumentasiFile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Smalot\PdfParser\Parser as PdfParser;
use PhpOffice\PhpWord\Element\TextRun;
use PhpOffice\PhpWord\IOFactory as WordFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;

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

    /**
     * Simpan data APBDes hasil input manual.
     * Jika Level = 3 (Rincian Kegiatan) dan admin mengunggah foto,
     * foto akan otomatis disimpan sebagai dokumentasi (jenis: realisasi)
     * yang terhubung ke baris APBDes ini.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tahun_anggaran' => 'required|integer',
            'kode'           => [
                'required', 'string', 'max:20',
                Rule::unique('apbdes', 'kode')->where(
                    fn ($query) => $query->where('tahun_anggaran', $request->input('tahun_anggaran'))
                ),
            ],
            'uraian'         => 'required|string|max:255',
            'jumlah'         => 'required|integer|min:0',
            'keterangan'     => 'nullable|string|max:255',
            'jenis'          => 'required|in:pendapatan,belanja,pembiayaan',
            'level'          => 'required|integer|min:1|max:3',
            'parent_id'      => 'nullable|exists:apbdes,id',
            'urutan'         => 'nullable|integer',
            // Foto hanya relevan untuk Level 3, tapi tetap divalidasi kalau ada file terkirim
            'foto_dokumentasi.*' => 'nullable|image|mimes:jpg,jpeg,png|max:5120', // maks 5MB per foto
        ], [
            'kode.unique' => 'Maaf, kode :input sudah ada pada tahun anggaran ini. Data gagal disimpan.',
            'foto_dokumentasi.*.image' => 'File yang diunggah harus berupa gambar (JPG/PNG).',
            'foto_dokumentasi.*.max'   => 'Ukuran setiap foto maksimal 5MB.',
        ]);

        // Pisahkan data foto — kolom ini tidak ada di tabel apbdes
        unset($data['foto_dokumentasi']);

        try {
            DB::transaction(function () use ($data, $request) {
                $apbdes = Apbdes::create($data);

                // Foto hanya diproses jika Level = 3 DAN memang ada file yang diunggah
                if ((int) $data['level'] === 3 && $request->hasFile('foto_dokumentasi')) {
                    $dokumentasi = ApbdesDokumentasi::create([
                        'apbdes_id'      => $apbdes->id,
                        'jenis'          => 'realisasi',
                        'tahun_anggaran' => $data['tahun_anggaran'],
                        'judul'          => 'Dokumentasi: ' . $data['uraian'],
                        'deskripsi'      => 'Diunggah otomatis saat input manual data APBDes.',
                        'tanggal'        => now(),
                    ]);

                    foreach ($request->file('foto_dokumentasi') as $foto) {
                        $path = $foto->store('apbdes/dokumentasi', 'public');

                        ApbdesDokumentasiFile::create([
                            'dokumentasi_id' => $dokumentasi->id,
                            'file'           => $path,
                            'tipe'           => $foto->getClientOriginalExtension(),
                        ]);
                    }
                }
            });
        } catch (\Illuminate\Database\QueryException $e) {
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
     * Unduh template Excel (.xlsx) untuk fitur "Impor dari Berkas".
     * Struktur kolom: Kode | Uraian | Jumlah | Jenis | Level | Keterangan
     * Dipanggil dari tombol "Unduh Template Excel" di modal impor.
     */
    public function downloadTemplateExcel()
    {
        return Excel::download(new ApbdesTemplateExport(), 'Template_Import_APBDes.xlsx');
    }

    /**
     * Unduh template Word (.docx) untuk fitur "Impor dari Berkas".
     * Berisi aturan pengisian + SATU tabel 3 kolom (Kode | Uraian | Jumlah).
     *
     * PENTING: importFromWord() membaca SEMUA tabel di dokumen dan melewati baris pertama
     * tiap tabel sebagai header. Karena itu template ini sengaja hanya memiliki satu tabel;
     * aturan pengisian ditulis sebagai paragraf/daftar biasa.
     * Dipanggil dari tombol "Unduh Template Word" di modal impor.
     */
    public function downloadTemplateWord()
    {
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Calibri');
        $phpWord->setDefaultFontSize(11);

        $section = $phpWord->addSection([
            'marginTop'    => 1134,
            'marginBottom' => 1134,
            'marginLeft'   => 1134,
            'marginRight'  => 1134,
        ]);

        $section->addText(
            'Template Import Data APBDes (Format Word)',
            ['bold' => true, 'size' => 16, 'color' => '1B5E20'],
            ['spaceAfter' => 60]
        );
        $section->addText(
            'Gunakan format ini agar sistem dapat membaca data secara otomatis saat diimpor.',
            ['color' => '64748B'],
            ['spaceAfter' => 240]
        );

        $section->addText('Aturan Pengisian:', ['bold' => true, 'color' => '1B5E20'], ['spaceAfter' => 80]);

        $aturan = [
            'Isi data pada tabel di bawah. Jangan mengubah baris judul kolom (baris pertama) dan jangan menambah tabel lain.',
            'Kode: angka bertingkat dipisah titik, contoh 5.1.1.01. Jumlah titik menentukan level (maksimal level 3).',
            'Judul kategori (contoh: PENDAPATAN DESA): kosongkan kolom Kode dan Jumlah. Sistem memberi kode AUTO-[tahun]-[nomor] dan level 1.',
            'Jumlah: angka, boleh memakai titik ribuan, contoh 15.000.000.',
            'Jenis data ditentukan otomatis dari kata pada Uraian ("pendapatan", "dana desa", "bagi hasil", "pembiayaan", "biaya", "belanja"). Jika tidak ada yang cocok, dianggap belanja.',
            'Baris contoh boleh dihapus atau ditimpa dengan data Anda.',
        ];
        foreach ($aturan as $baris) {
            $section->addListItem($baris, 0, null, null, ['spaceAfter' => 60]);
        }

        $section->addTextBreak(1);

        // Baris contoh: [Kode, Uraian, Jumlah, judul kategori?]
        $contoh = [
            ['',         'PENDAPATAN DESA',                          '',            true],
            ['4.1.1',    'Dana Desa',                                '800.000.000', false],
            ['4.1.2',    'Bagi Hasil Pajak dan Retribusi',           '45.000.000',  false],
            ['',         'BELANJA DESA',                             '',            true],
            ['5.1',      'Bidang Penyelenggaraan Pemerintahan Desa', '0',           false],
            ['5.1.1',    'Belanja Pegawai',                          '15.000.000',  false],
            ['5.1.1.01', 'Penghasilan Tetap Kepala Desa',            '12.000.000',  false],
        ];

        // Lebar kolom (twips) — total 9638 = lebar A4 dikurangi margin kiri/kanan
        $lebar = [1800, 5238, 2600];

        $table = $section->addTable([
            'borderSize'  => 6,
            'borderColor' => 'CBD5E1',
            'cellMargin'  => 60,
        ]);

        // Baris judul kolom (dilewati oleh importer)
        $table->addRow(null, ['tblHeader' => true]);
        foreach (['Kode', 'Uraian', 'Jumlah (Rp)'] as $i => $judul) {
            $table->addCell($lebar[$i], ['bgColor' => '2E7D32', 'valign' => 'center'])
                ->addText(
                    $judul,
                    ['bold' => true, 'color' => 'FFFFFF'],
                    $i === 2 ? ['alignment' => Jc::END] : []
                );
        }

        foreach ($contoh as [$kode, $uraian, $jumlah, $judulKategori]) {
            $table->addRow();
            $gayaCell = $judulKategori ? ['bgColor' => 'F1F5F9'] : [];
            $gayaFont = ['bold' => $judulKategori];

            $table->addCell($lebar[0], $gayaCell)->addText($kode, $gayaFont);
            $table->addCell($lebar[1], $gayaCell)->addText($uraian, $gayaFont);
            $table->addCell($lebar[2], $gayaCell)->addText($jumlah, $gayaFont, ['alignment' => Jc::END]);
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'apbdes_tpl_');
        WordFactory::createWriter($phpWord, 'Word2007')->save($tempFile);

        return response()->download($tempFile, 'Template_Import_APBDes.docx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Deteksi jenis (pendapatan/belanja/pembiayaan) secara lebih fleksibel.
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

        return 'belanja';
    }

    /**
     * Helper 1: Import dari Excel / CSV
     * Kolom yang diharapkan: Kode | Uraian | Jumlah | Jenis | Level | Keterangan
     */
    private function importFromExcel($file, $tahun): int
    {
        $rows = Excel::toArray([], $file)[0] ?? [];

        $count     = 0;
        $autoIndex = 0;

        DB::transaction(function () use ($rows, $tahun, &$count, &$autoIndex) {
            foreach ($rows as $i => $row) {
                if (empty(array_filter($row))) continue;

                $kode   = trim((string) ($row[0] ?? ''));
                $uraian = trim((string) ($row[1] ?? ''));

                if ($i === 0 && strtolower($kode) === 'kode') continue;

                if ($kode === '') {
                    if ($uraian === '') continue;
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
     * Tabel yang diharapkan: Kode | Uraian | Jumlah (baris pertama = judul kolom).
     */
    private function importFromWord($file, $tahun): int
    {
        $phpWord   = WordFactory::load($file->getPathname());
        $count     = 0;
        $autoIndex = 0;

        DB::transaction(function () use ($phpWord, $tahun, &$count, &$autoIndex) {
            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    if (method_exists($element, 'getRows')) {
                        foreach ($element->getRows() as $rowIndex => $row) {
                            if ($rowIndex === 0) continue;

                            $cells = $row->getCells();
                            if (count($cells) >= 3) {
                                $kode   = $this->wordCellText($cells[0]);
                                $uraian = $this->wordCellText($cells[1]);
                                $jumlah = $this->wordCellText($cells[2]);

                                if ($kode === '') {
                                    if ($uraian === '') continue;
                                    $autoIndex++;
                                    $kode  = 'AUTO-' . $tahun . '-' . $autoIndex;
                                    $level = 1;
                                } else {
                                    // Jumlah titik pada kode menentukan level (maks. 3), sama seperti impor PDF
                                    $level = min(3, substr_count($kode, '.') + 1);
                                }

                                Apbdes::updateOrCreate(
                                    ['tahun_anggaran' => $tahun, 'kode' => $kode],
                                    [
                                        'uraian' => $uraian,
                                        'jumlah' => $this->cleanNumber($jumlah),
                                        'jenis'  => $this->detectJenis($uraian),
                                        'level'  => $level,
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
     * Ambil teks dari sel tabel PhpWord.
     * Cell tidak punya method getText(); teks berada di dalam elemen anaknya
     * (biasanya TextRun yang berisi Text).
     */
    private function wordCellText($cell): string
    {
        $parts = [];

        foreach ($cell->getElements() as $element) {
            if ($element instanceof TextRun) {
                $teks = '';
                foreach ($element->getElements() as $child) {
                    if (method_exists($child, 'getText')) {
                        $teks .= (string) $child->getText();
                    }
                }
                $parts[] = $teks;
            } elseif (method_exists($element, 'getText')) {
                $parts[] = (string) $element->getText();
            }
        }

        return trim(implode(' ', array_filter(array_map('trim', $parts), fn ($t) => $t !== '')));
    }

    /**
     * Bersihkan string angka dari format ribuan/rupiah
     */
    private function cleanNumber($value): float
    {
        $value = trim((string) $value);
        $value = preg_replace('/[^0-9.,\-]/', '', $value);

        if (preg_match('/^\d{1,3}(\.\d{3})*(,\d+)?$/', $value)) {
            $value = str_replace('.', '', $value);
            $value = str_replace(',', '.', $value);
        } else {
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
            'jumlah'         => 'required|integer|min:0',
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

    public function exportExcel(Request $request)
    {
        $tahun = $request->get('tahun', Apbdes::tahunTersedia()->first());

        $items = Apbdes::where('tahun_anggaran', $tahun)
            ->orderBy('kode')
            ->get();

        return Excel::download(new ApbdesExport($items, $tahun), "APBDes_{$tahun}.xlsx");
    }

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