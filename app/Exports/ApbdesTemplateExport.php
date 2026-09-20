<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Template Excel untuk fitur "Impor Data APBDes".
 *
 * Sheet 1 "Template APBDes" : sheet yang dibaca sistem saat impor (ApbdesTemplateDataSheet).
 * Sheet 2 "Keterangan"      : penjelasan kolom + contoh pengisian, TIDAK dibaca sistem
 *                             (ApbdesTemplateKeteranganSheet).
 *
 * Urutan sheet penting: ApbdesController::importFromExcel() hanya membaca sheet pertama.
 */
class ApbdesTemplateExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new ApbdesTemplateDataSheet(),
            new ApbdesTemplateKeteranganSheet(),
        ];
    }
}