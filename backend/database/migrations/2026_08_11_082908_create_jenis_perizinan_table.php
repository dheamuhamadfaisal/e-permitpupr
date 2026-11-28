<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel master data jenis perizinan.
     * Dikelola oleh Admin, digunakan oleh Pemohon saat membuat permohonan.
     */
    public function up(): void
    {
        Schema::create('jenis_perizinan', function (Blueprint $table) {
            $table->id();

            // Kode unik jenis perizinan, contoh: IMB, SLF, SKRK
            $table->string('kode', 20)->unique()
                  ->comment('Kode unik jenis perizinan, contoh: IMB, SLF, SKRK');

            // Nama lengkap jenis perizinan
            $table->string('nama')
                  ->comment('Nama lengkap jenis perizinan');

            // Deskripsi singkat
            $table->text('deskripsi')->nullable()
                  ->comment('Penjelasan singkat tentang jenis perizinan');

            // Persyaratan dokumen — disimpan sebagai JSON array of strings
            $table->json('persyaratan')->nullable()
                  ->comment('Daftar persyaratan dokumen dalam format JSON array');

            // Estimasi waktu proses dalam hari kerja
            $table->unsignedSmallInteger('estimasi_waktu')->default(14)
                  ->comment('Estimasi waktu penyelesaian dalam hari kerja');

            // Status: aktif = tersedia untuk pemohon, nonaktif = disembunyikan
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')
                  ->comment('Status: aktif = tersedia untuk pemohon, nonaktif = disembunyikan');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_perizinan');
    }
};
