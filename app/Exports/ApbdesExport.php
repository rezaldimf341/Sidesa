<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ApbdesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, WithColumnWidths
{
    protected $items;
    protected $tahun;

    public function __construct($items, $tahun)
    {
        $this->items = $items;
        $this->tahun = $tahun;
    }

    public function collection()
    {
        return $this->items;
    }

    public function headings(): array
    {
        return ['Kode', 'Uraian Account', 'Jumlah (Rp)', 'Jenis', 'Level', 'Keterangan'];
    }

    public function map($item): array
    {
        // Beri indentasi visual sesuai level, mirip tampilan tabel di web
        $indent = str_repeat('    ', max(0, $item->level - 1));

        return [
            $item->kode,
            $indent . $item->uraian,
            (float) $item->jumlah,
            ucfirst($item->jenis),
            $item->level,
            $item->keterangan,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Baris judul tebal
        $sheet->getStyle('A1:F1')->getFont()->setBold(true);

        // Format kolom Jumlah sebagai angka ribuan
        $highestRow = $sheet->getHighestRow();
        $sheet->getStyle("C2:C{$highestRow}")
            ->getNumberFormat()
            ->setFormatCode('#,##0');

        // Tebalkan baris level 1 (baris kategori utama)
        foreach ($this->items as $i => $item) {
            $rowNumber = $i + 2; // +2 karena baris 1 = heading
            if ($item->level == 1) {
                $sheet->getStyle("A{$rowNumber}:F{$rowNumber}")->getFont()->setBold(true);
            }
        }

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 45,
            'C' => 20,
            'D' => 15,
            'E' => 8,
            'F' => 30,
        ];
    }

    public function title(): string
    {
        return "APBDes {$this->tahun}";
    }
}