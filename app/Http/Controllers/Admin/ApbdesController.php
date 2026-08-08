<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apbdes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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
            'kode'           => 'required|string|max:20',
            'uraian'         => 'required|string|max:255',
            'jumlah'         => 'required|numeric',
            'keterangan'     => 'nullable|string|max:255',
            'jenis'          => 'required|in:pendapatan,belanja,pembiayaan',
            'level'          => 'required|integer|min:1|max:3',
            'parent_id'      => 'nullable|exists:apbdes,id',
            'urutan'         => 'nullable|integer',
        ]);

        Apbdes::create($data);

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
     * Helper 1: Import dari Excel / CSV
     * Kolom yang diharapkan: Kode | Uraian | Jumlah | Jenis | Level | Keterangan | Parent Kode
     */
    private function importFromExcel($file, $tahun): int
    {
        $rows = Excel::toArray([], $file)[0] ?? [];

        $count = 0;

        DB::transaction(function () use ($rows, $tahun, &$count) {
            foreach ($rows as $i => $row) {
                // Lewati baris kosong
                if (empty(array_filter($row))) continue;

                $kode = trim((string) ($row[0] ?? ''));

                // Lewati baris header: baris pertama, atau kalau kolom "jumlah" bukan angka
                if ($i === 0 && !is_numeric($this->cleanNumber($row[2] ?? ''))) continue;
                if ($kode === '' || strtolower($kode) === 'kode') continue;

                $jenis = strtolower(trim((string) ($row[3] ?? 'belanja')));
                if (!in_array($jenis, ['pendapatan', 'belanja', 'pembiayaan'])) {
                    $jenis = 'belanja';
                }

                Apbdes::updateOrCreate(
                    ['tahun_anggaran' => $tahun, 'kode' => $kode],
                    [
                        'uraian'     => trim((string) ($row[1] ?? '-')),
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
     * Membaca baris teks berformat: [Kode] [Uraian] [Jumlah]
     * Contoh: "5.1.13 Belanja Pegawai 15.000.000"
     */
    private function importFromPdf($file, $tahun): int
    {
        $parser = new PdfParser();
        $pdf    = $parser->parseFile($file->getPathname());
        $text   = $pdf->getText();

        $lines = preg_split('/\r\n|\r|\n/', $text);
        $count = 0;

        DB::transaction(function () use ($lines, $tahun, &$count) {
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '') continue;

                // Cari baris berformat: [Kode angka bertitik] [Uraian] [Nominal]
                if (preg_match('/^([\d]+(?:\.[\d]+)*)\s+(.+?)\s+([\d.,]+)$/', $line, $matches)) {
                    $kode = $matches[1];

                    Apbdes::updateOrCreate(
                        ['tahun_anggaran' => $tahun, 'kode' => $kode],
                        [
                            'uraian' => trim($matches[2]),
                            'jumlah' => $this->cleanNumber($matches[3]),
                            'jenis'  => 'belanja', // Default jenis jika PDF berupa teks bebas
                            'level'  => substr_count($kode, '.') + 1 > 3 ? 3 : substr_count($kode, '.') + 1,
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
        $phpWord = WordFactory::load($file->getPathname());
        $count   = 0;

        DB::transaction(function () use ($phpWord, $tahun, &$count) {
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

                                if ($kode === '') continue;

                                Apbdes::updateOrCreate(
                                    ['tahun_anggaran' => $tahun, 'kode' => $kode],
                                    [
                                        'uraian' => $uraian,
                                        'jumlah' => $this->cleanNumber($jumlah),
                                        'jenis'  => 'belanja',
                                        'level'  => 3,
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
            'kode'           => 'required|string|max:20',
            'uraian'         => 'required|string|max:255',
            'jumlah'         => 'required|numeric',
            'keterangan'     => 'nullable|string|max:255',
            'jenis'          => 'required|in:pendapatan,belanja,pembiayaan',
            'level'          => 'required|integer|min:1|max:3',
            'parent_id'      => 'nullable|exists:apbdes,id',
            'urutan'         => 'nullable|integer',
        ]);

        $apbdes->update($data);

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
}