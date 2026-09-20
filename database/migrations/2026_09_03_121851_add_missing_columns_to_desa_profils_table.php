<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('desa_profils', function (Blueprint $table) {
            if (!Schema::hasColumn('desa_profils', 'tahun_berdiri')) {
                $table->integer('tahun_berdiri')->nullable();
            }
            if (!Schema::hasColumn('desa_profils', 'dusun')) {
                $table->string('dusun')->nullable();
            }
            if (!Schema::hasColumn('desa_profils', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable();
            }
            if (!Schema::hasColumn('desa_profils', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('desa_profils', function (Blueprint $table) {
            $table->dropColumn(['tahun_berdiri', 'dusun', 'latitude', 'longitude']);
        });
    }
};