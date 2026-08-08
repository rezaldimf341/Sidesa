<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apbdes', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tahun_anggaran');
            $table->string('kode', 20); // contoh: 4, 4.1, 5.1.1
            $table->string('uraian');
            $table->decimal('jumlah', 18, 2)->default(0);
            $table->string('keterangan')->nullable();
            $table->enum('jenis', ['pendapatan', 'belanja', 'pembiayaan'])->default('belanja');
            $table->unsignedTinyInteger('level')->default(1); // 1=kategori utama, 2=bidang/sub, 3=rincian kegiatan
            $table->foreignId('parent_id')->nullable()->constrained('apbdes')->nullOnDelete();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();

            $table->unique(['tahun_anggaran', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apbdes');
    }
};
