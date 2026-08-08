<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumentasi_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dokumentasi_id')
                  ->constrained('apbdes_dokumentasis')
                  ->cascadeOnDelete(); // File ikut terhapus jika dokumentasi dihapus
            $table->string('file'); // Path file di storage
            $table->enum('tipe', ['gambar', 'dokumen'])->default('gambar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasi_files');
    }
};