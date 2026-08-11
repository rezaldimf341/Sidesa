<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desa_profils', function (Blueprint $table) {
            $table->id();

            // Informasi umum
            $table->string('nama_desa');
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten')->nullable();
            $table->string('provinsi')->nullable();
            $table->unsignedSmallInteger('tahun_berdiri')->nullable();
            $table->string('no_telp', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('alamat_kantor')->nullable();

            // Data wilayah
            $table->text('dusun')->nullable();
            $table->string('batas_utara')->nullable();
            $table->string('batas_selatan')->nullable();
            $table->string('batas_timur')->nullable();
            $table->string('batas_barat')->nullable();
            $table->string('luas_wilayah', 100)->nullable();
            $table->unsignedInteger('jumlah_penduduk')->nullable();

            // Peta desa
            $table->decimal('latitude', 10, 6)->nullable();
            $table->decimal('longitude', 10, 6)->nullable();
            $table->string('peta_wilayah')->nullable();

            // Sejarah, visi & misi
            $table->longText('sejarah')->nullable();
            $table->longText('visi')->nullable();
            $table->longText('misi')->nullable();

            // Media
            $table->string('logo')->nullable();
            $table->string('foto_kantor')->nullable();

            // Kepala desa
            $table->string('kepala_desa')->nullable();
            $table->string('jabatan_kepala_desa')->nullable();
            $table->string('foto_kepala_desa')->nullable();
            $table->longText('sambutan_kepala_desa')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desa_profils');
    }
};
