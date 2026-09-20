<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Sheet 2 template Excel — "Keterangan": penjelasan kolom dan contoh pengisian.
 * Sheet ini TIDAK dibaca oleh sistem saat impor (importer hanya membaca sheet pertama).
 *
 * Tata letak kolom (A-H) dibuat sejajar dengan sheet 1 supaya contoh mudah dibandingkan:
 *   A Jenis Baris | B Kode | C Uraian | D Jumlah | E Jenis | F Level | G Keterangan | H Penjelasan
 */
class ApbdesTemplateKeteranganSheet extends DefaultValueBinder implements
    FromArray,
    WithStyles,
    WithColumnWidths,
    WithTitle,
    WithCustomValueBinder
{
    public function title(): string
    {
        return 'Keterangan';
    }

    /**
     * Setiap elemen: ['type' => jenis baris (untuk styling), 'cells' => isi kolom A..H]
     * Nomor baris di Excel = indeks + 1.
     */
    private function rows(): array
    {
        return [
            ['type' => 'title', 'cells' => ['KETERANGAN & CONTOH PENGISIAN TEMPLATE APBDES']],
            ['type' => 'note',  'cells' => ['Sistem hanya membaca sheet pertama ("Template APBDes"). Sheet ini hanya panduan dan tidak ikut diimpor.']],
            ['type' => 'blank', 'cells' => []],

            // ---- A. Penjelasan kolom (kolom C:G digabung untuk teks penjelasan) ----
            ['type' => 'section', 'cells' => ['A. Penjelasan Kolom']],
            ['type' => 'head1',   'cells' => ['Kolom', 'Wajib diisi', 'Penjelasan', null, null, null, null, 'Contoh isi']],
            ['type' => 'row1',    'cells' => ['Kode', 'Ya*', 'Angka bertingkat dipisah titik. *Kosongkan khusus untuk judul kategori.', null, null, null, null, '5.1.1.01']],
            ['type' => 'row1',    'cells' => ['Uraian', 'Ya', 'Nama akun, bidang, atau kegiatan.', null, null, null, null, 'Belanja Pegawai']],
            ['type' => 'row1',    'cells' => ['Jumlah', 'Ya', 'Angka tanpa "Rp". Titik ribuan boleh (15.000.000). Isi 0 untuk judul kategori / bidang.', null, null, null, null, '15000000']],
            ['type' => 'row1',    'cells' => ['Jenis', 'Tidak', 'pendapatan / belanja / pembiayaan. Jika kosong, ditentukan otomatis dari kata pada Uraian.', null, null, null, null, 'belanja']],
            ['type' => 'row1',    'cells' => ['Level', 'Tidak', '1 = Kategori Utama, 2 = Bidang / Sub Kategori, 3 = Rincian Kegiatan. Jika kosong dianggap 1.', null, null, null, null, '3']],
            ['type' => 'row1',    'cells' => ['Keterangan', 'Tidak', 'Catatan bebas (opsional).', null, null, null, null, 'Sesuai SK Kepala Desa']],
            ['type' => 'blank',   'cells' => []],

            // ---- B. Contoh pengisian per jenis baris ----
            ['type' => 'section', 'cells' => ['B. Contoh Pengisian per Jenis Baris']],
            ['type' => 'head2',   'cells' => ['Jenis Baris', 'Kode', 'Uraian', 'Jumlah', 'Jenis', 'Level', 'Keterangan', 'Penjelasan']],
            ['type' => 'row2',    'cells' => ['Judul kategori',        '(kosong)', 'PENDAPATAN DESA',                          0,         'pendapatan', 1, null,                    'Kode dikosongkan. Sistem membuat kode AUTO-[tahun]-[nomor].']],
            ['type' => 'row2',    'cells' => ['Bidang / sub kategori', '5.1',      'Bidang Penyelenggaraan Pemerintahan Desa', 0,         'belanja',    2, null,                    'Jumlah 0 karena nominalnya ada pada baris rincian (level 3).']],
            ['type' => 'row2',    'cells' => ['Rincian kegiatan',      '5.1.1',    'Belanja Pegawai',                          15000000,  'belanja',    3, null,                    'Baris rincian berisi nominal anggaran.']],
            ['type' => 'row2',    'cells' => ['Rincian + keterangan',  '5.1.1.01', 'Penghasilan Tetap Kepala Desa',            12000000,  'belanja',    3, 'Sesuai SK Kepala Desa', 'Kolom Keterangan boleh diisi bila perlu.']],
            ['type' => 'row2',    'cells' => ['Pendapatan',            '4.1.1',    'Dana Desa',                                800000000, 'pendapatan', 3, null,                    'Contoh baris pendapatan.']],
            ['type' => 'row2',    'cells' => ['Pembiayaan',            '6.1.1',    'SILPA Tahun Sebelumnya',                   50000000,  'pembiayaan', 3, null,                    'Contoh baris pembiayaan.']],
            ['type' => 'blank',   'cells' => []],

            // ---- C. Catatan penting ----
            ['type' => 'section', 'cells' => ['C. Catatan Penting']],
            ['type' => 'catatan', 'cells' => ['1. Jangan mengubah atau menghapus baris judul kolom (baris 1) pada sheet "Template APBDes".']],
            ['type' => 'catatan', 'cells' => ['2. Tahun anggaran dipilih pada formulir impor di aplikasi, bukan ditulis di berkas ini.']],
            ['type' => 'catatan', 'cells' => ['3. Kode yang sama pada tahun anggaran yang sama akan MENIMPA data lama (diperbarui, bukan digandakan).']],
            ['type' => 'catatan', 'cells' => ['4. Kolom Kode sudah berformat teks. Jangan diubah ke format angka agar kode seperti 5.1.10 tidak berubah menjadi 5,1.']],
            ['type' => 'catatan', 'cells' => ['5. Kolom Jenis dan Level tersedia dalam bentuk dropdown sampai baris 300.']],
            ['type' => 'catatan', 'cells' => ['6. Baris contoh pada sheet "Template APBDes" boleh dihapus atau ditimpa dengan data Anda.']],
        ];
    }

    public function array(): array
    {
        return array_map(
            fn (array $row) => array_pad($row['cells'], 8, null),
            $this->rows()
        );
    }

    /**
     * Semua teks disimpan sebagai TEKS agar contoh kode seperti "5.1" tidak berubah menjadi angka.
     * Angka sungguhan (Jumlah, Level) dikirim sebagai integer sehingga tetap numerik.
     */
    public function bindValue(Cell $cell, $value): bool
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function columnWidths(): array
    {
        return [
            'A' => 24,
            'B' => 14,
            'C' => 44,
            'D' => 16,
            'E' => 14,
            'F' => 10,
            'G' => 26,
            'H' => 62,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $garis = [
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
            ],
        ];
        $header = [
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2E7D32']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ];

        foreach ($this->rows() as $i => $row) {
            $r = $i + 1;

            switch ($row['type']) {
                case 'title':
                    $sheet->mergeCells("A{$r}:H{$r}");
                    $sheet->getStyle("A{$r}")->applyFromArray([
                        'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '1B5E20']],
                    ]);
                    $sheet->getRowDimension($r)->setRowHeight(24);
                    break;

                case 'note':
                    $sheet->mergeCells("A{$r}:H{$r}");
                    $sheet->getStyle("A{$r}")->applyFromArray([
                        'font' => ['italic' => true, 'color' => ['rgb' => '64748B']],
                    ]);
                    break;

                case 'section':
                    $sheet->mergeCells("A{$r}:H{$r}");
                    $sheet->getStyle("A{$r}:H{$r}")->applyFromArray([
                        'font'    => ['bold' => true, 'size' => 12, 'color' => ['rgb' => '1B5E20']],
                        'borders' => [
                            'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '2E7D32']],
                        ],
                    ]);
                    break;

                case 'head1':
                    $sheet->mergeCells("C{$r}:G{$r}");
                    $sheet->getStyle("A{$r}:H{$r}")->applyFromArray($header + $garis);
                    break;

                case 'row1':
                    $sheet->mergeCells("C{$r}:G{$r}");
                    $sheet->getStyle("A{$r}:H{$r}")->applyFromArray($garis);
                    $sheet->getStyle("A{$r}")->getFont()->setBold(true);
                    $sheet->getStyle("B{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("H{$r}")->getFont()->getColor()->setRGB('1B5E20');
                    break;

                case 'head2':
                    $sheet->getStyle("A{$r}:H{$r}")->applyFromArray($header + $garis);
                    break;

                case 'row2':
                    $sheet->getStyle("A{$r}:H{$r}")->applyFromArray($garis);
                    $sheet->getStyle("A{$r}")->getFont()->setBold(true);
                    $sheet->getStyle("D{$r}")->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("F{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("H{$r}")->getFont()->getColor()->setRGB('64748B');
                    break;

                case 'catatan':
                    $sheet->mergeCells("A{$r}:H{$r}");
                    break;
            }
        }

        return [];
    }
}