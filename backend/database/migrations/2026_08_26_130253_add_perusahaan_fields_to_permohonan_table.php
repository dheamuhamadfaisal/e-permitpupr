<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->string('nama_perusahaan')->nullable()->after('jenis_perizinan_id')
                  ->comment('Nama Perusahaan pemohon');
            $table->string('nama_direktur')->nullable()->after('nama_perusahaan')
                  ->comment('Nama Direktur / Penanggung Jawab');
            $table->string('no_hp_penanggung_jawab')->nullable()->after('nama_direktur')
                  ->comment('No HP Penanggung Jawab');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->dropColumn(['nama_perusahaan', 'nama_direktur', 'no_hp_penanggung_jawab']);
        });
    }
};
