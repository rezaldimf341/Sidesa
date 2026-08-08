<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel baru untuk menampung banyak file per dokumentasi
        // (foto fisik bisa banyak, dokumen non-fisik seperti RAB biasanya cukup satu)
        Schema::create('apbdes_dokumentasi_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dokumentasi_id')->constrained('apbdes_dokumentasis')->cascadeOnDelete();
            $table->string('file');
            $table->string('tipe')->nullable(); // 'gambar' | 'dokumen', diisi otomatis di controller
            $table->timestamps();
        });

        // Pindahkan data file lama (kalau ada) ke tabel baru supaya tidak hilang
        if (Schema::hasColumn('apbdes_dokumentasis', 'file')) {
            DB::table('apbdes_dokumentasis')->whereNotNull('file')->get()->each(function ($row) {
                DB::table('apbdes_dokumentasi_files')->insert([
                    'dokumentasi_id' => $row->id,
                    'file' => $row->file,
                    'tipe' => in_array(strtolower(pathinfo($row->file, PATHINFO_EXTENSION)), ['jpg','jpeg','png']) ? 'gambar' : 'dokumen',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

            Schema::table('apbdes_dokumentasis', function (Blueprint $table) {
                $table->dropColumn('file');
            });
        }
    }

    public function down(): void
    {
        Schema::table('apbdes_dokumentasis', function (Blueprint $table) {
            $table->string('file')->nullable();
        });

        Schema::dropIfExists('apbdes_dokumentasi_files');
    }
};
