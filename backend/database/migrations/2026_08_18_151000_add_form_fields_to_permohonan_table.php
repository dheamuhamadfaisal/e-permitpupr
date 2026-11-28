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
            $table->string('rencana_kegiatan')->nullable()->after('jenis_perizinan_id')
                  ->comment('Rencana kegiatan / pembangunan (KRK & Siteplan)');
            $table->text('alamat_lengkap')->nullable()->after('rencana_kegiatan')
                  ->comment('Alamat lokasi: KP, RT, RW, Desa, Kecamatan, Garut');
            $table->string('luas_area')->nullable()->after('alamat_lengkap')
                  ->comment('Luas area lokasi (m2)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->dropColumn(['rencana_kegiatan', 'alamat_lengkap', 'luas_area']);
        });
    }
};
