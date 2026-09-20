<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Sheet 1 template Excel — sheet yang dibaca oleh ApbdesController::importFromExcel().
 *
 * Urutan kolom (A-F) HARUS sama dengan importer:
 *   Kode | Uraian | Jumlah | Jenis | Level | Keterangan
 */
class ApbdesTemplateDataSheet extends DefaultValueBinder implements
    FromArray,
    WithHeadings,
    WithStyles,
    WithColumnWidths,
    WithTitle,
    WithCustomValueBinder
{
    /** Baris terakhir yang diberi format/validasi agar admin bisa menambah baris sendiri */
    private const MAX_ROW = 300;

    public function title(): string
    {
        return 'Template APBDes';
    }

    public function headings(): array
    {
        return ['Kode', 'Uraian', 'Jumlah', 'Jenis', 'Level', 'Keterangan'];
    }

    /**
     * Baris contoh: [Kode, Uraian, Jumlah, Jenis, Level, Keterangan]
     * Kode = null berarti baris judul kategori (kode AUTO dibuat otomatis oleh sistem).
     */
    private function contoh(): array
    {
        return [
            [null,       'PENDAPATAN DESA',                          0,         'pendapatan', 1, null],
            ['4.1.1',    'Dana Desa',                                800000000, 'pendapatan', 3, null],
            ['4.1.2',    'Bagi Hasil Pajak dan Retribusi',           45000000,  'pendapatan', 3, null],
            [null,       'BELANJA DESA',                             0,         'belanja',    1, null],
            ['5.1',      'Bidang Penyelenggaraan Pemerintahan Desa', 0,         'belanja',    2, null],
            ['5.1.1',    'Belanja Pegawai',                          15000000,  'belanja',    3, null],
            ['5.1.1.01', 'Penghasilan Tetap Kepala Desa',            12000000,  'belanja',    3, 'Contoh keterangan'],
        ];
    }

    public function array(): array
    {
        return $this->contoh();
    }

    /**
     * Paksa kolom A (Kode) tersimpan sebagai TEKS.
     * Tanpa ini Excel mengubah "5.1" menjadi angka 5,1 dan "5.10" menjadi 5,1 (nol hilang).
     */
    public function bindValue(Cell $cell, $value): bool
    {
        if ($cell->getColumn() === 'A' && is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function columnWidths(): array
    {
        return [
            'A' => 14,
            'B' => 48,
            'C' => 18,
            'D' => 14,
            'E' => 8,
            'F' => 30,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $max        = self::MAX_ROW;
        $lastContoh = count($this->contoh()) + 1;

        // Header kolom
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2E7D32']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        // Border tabel contoh
        $sheet->getStyle("A1:F{$lastContoh}")->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
            ],
        ]);

        // Baris judul kategori ditebalkan
        foreach ($this->contoh() as $i => $baris) {
            if ($baris[0] === null) {
                $r = $i + 2;
                $sheet->getStyle("A{$r}:F{$r}")->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                ]);
            }
        }

        // Format kolom: Kode = teks, Jumlah = angka ribuan, Level = tengah
        $sheet->getStyle("A2:A{$max}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $sheet->getStyle("C2:C{$max}")->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle("E2:E{$max}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Dropdown kolom Jenis
        $jenis = new DataValidation();
        $jenis->setType(DataValidation::TYPE_LIST);
        $jenis->setErrorStyle(DataValidation::STYLE_STOP);
        $jenis->setAllowBlank(true);
        $jenis->setShowDropDown(true);
        $jenis->setShowErrorMessage(true);
        $jenis->setErrorTitle('Jenis tidak valid');
        $jenis->setError('Pilih: pendapatan, belanja, atau pembiayaan.');
        $jenis->setFormula1('"pendapatan,belanja,pembiayaan"');
        $sheet->setDataValidation("D2:D{$max}", $jenis);

        // Dropdown kolom Level
        $level = new DataValidation();
        $level->setType(DataValidation::TYPE_LIST);
        $level->setErrorStyle(DataValidation::STYLE_STOP);
        $level->setAllowBlank(true);
        $level->setShowDropDown(true);
        $level->setShowErrorMessage(true);
        $level->setErrorTitle('Level tidak valid');
        $level->setError('Pilih level 1, 2, atau 3.');
        $level->setFormula1('"1,2,3"');
        $sheet->setDataValidation("E2:E{$max}", $level);

        $sheet->freezePane('A2');

        return [];
    }
}