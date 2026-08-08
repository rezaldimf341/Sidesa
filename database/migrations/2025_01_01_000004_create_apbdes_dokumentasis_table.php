<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apbdes_dokumentasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apbdes_id')->nullable()->constrained('apbdes')->nullOnDelete();
            $table->unsignedSmallInteger('tahun_anggaran');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('file'); // path gambar/dokumen bukti realisasi
            $table->date('tanggal')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apbdes_dokumentasis');
    }
};
