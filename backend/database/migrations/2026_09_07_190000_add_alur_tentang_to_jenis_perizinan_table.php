<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom 'alur' dan 'tentang' ke tabel jenis_perizinan.
     * - alur: JSON array langkah-langkah alur pelayanan (ditampilkan di informasi publik)
     * - tentang: Teks deskripsi panjang tentang layanan (ditampilkan di modal informasi pemohon)
     */
    public function up(): void
    {
        Schema::table('jenis_perizinan', function (Blueprint $table) {
            $table->json('alur')->nullable()->after('persyaratan')
                  ->comment('Daftar langkah alur pelayanan dalam format JSON array of strings');
            $table->text('tentang')->nullable()->after('deskripsi')
                  ->comment('Deskripsi panjang tentang layanan untuk ditampilkan di halaman informasi publik');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jenis_perizinan', function (Blueprint $table) {
            $table->dropColumn(['alur', 'tentang']);
        });
    }
};
