<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('desa_profils', function (Blueprint $table) {
            $table->string('jabatan_kepala_desa')->nullable()->after('kepala_desa');
            $table->string('foto_kepala_desa')->nullable()->after('foto_kantor');
            $table->text('sambutan_kepala_desa')->nullable()->after('foto_kepala_desa');
        });
    }

    public function down(): void
    {
        Schema::table('desa_profils', function (Blueprint $table) {
            $table->dropColumn(['jabatan_kepala_desa', 'foto_kepala_desa', 'sambutan_kepala_desa']);
        });
    }
};
