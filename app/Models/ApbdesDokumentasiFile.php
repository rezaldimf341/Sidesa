<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApbdesDokumentasiFile extends Model
{
    protected $table = 'apbdes_dokumentasi_files';

    protected $fillable = ['dokumentasi_id', 'file', 'tipe'];

    public function dokumentasi(): BelongsTo
    {
        return $this->belongsTo(ApbdesDokumentasi::class, 'dokumentasi_id');
    }
}