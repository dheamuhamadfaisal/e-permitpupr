<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel utama pengajuan permohonan perizinan.
     * Dibuat oleh Pemohon, diproses oleh Operator → Petugas → Verifikator.
     */
    public function up(): void
    {
        Schema::create('permohonan', function (Blueprint $table) {
            $table->id();

            // Nomor permohonan unik, dibuat otomatis oleh sistem
            // Format: PM-YYYY-NNNNN  contoh: PM-2026-00001
            $table->string('nomor_permohonan', 30)->unique()
                  ->comment('Nomor permohonan unik, format: PM-YYYY-NNNNN');

            // Pemohon yang mengajukan — diambil dari token, BUKAN dari request
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Jenis perizinan yang dipilih
            $table->foreignId('jenis_perizinan_id')
                  ->constrained('jenis_perizinan')
                  ->restrictOnDelete();

            // Tanggal pengajuan resmi — diset saat submit (draft → diajukan)
            $table->date('tanggal_pengajuan')->nullable()
                  ->comment('Diisi saat pemohon submit permohonan');

            // Status permohonan mengikuti workflow sistem
            $table->enum('status', [
                'draft',
                'diajukan',
                'pemeriksaan_administrasi',
                'tidak_lengkap',
                'lengkap',
                'didisposisikan',
                'pemeriksaan_teknis',
                'survey',
                'rekomendasi',
                'menunggu_verifikasi',
                'revisi',
                'disetujui',
                'ditolak',
                'selesai',
            ])->default('draft');

            // Keterangan / catatan pemohon
            $table->text('keterangan')->nullable()
                  ->comment('Keterangan atau catatan dari pemohon');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonan');
    }
};
