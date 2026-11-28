<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel dokumen/berkas persyaratan yang diupload oleh pemohon.
     * Setiap baris = satu file yang diupload untuk satu permohonan.
     */
    public function up(): void
    {
        Schema::create('permohonan_dokumen', function (Blueprint $table) {
            $table->id();

            $table->foreignId('permohonan_id')
                  ->constrained('permohonan')
                  ->cascadeOnDelete();

            // Jenis/nama persyaratan, contoh: KTP, Sertifikat Tanah, Gambar Rencana
            $table->string('jenis_dokumen', 100)
                  ->comment('Jenis/nama persyaratan dokumen');

            // Nama file asli dari pemohon (untuk tampilan di UI)
            $table->string('nama_file')
                  ->comment('Nama file asli dari pemohon');

            // Path relatif ke storage disk
            // Contoh: dokumen/1/a3f2b1c4-uuid.pdf
            $table->string('path')
                  ->comment('Path file relatif di storage disk');

            // MIME type file untuk validasi tampilan
            $table->string('mime_type', 100)
                  ->comment('MIME type file, contoh: application/pdf');

            // Ukuran file dalam bytes
            $table->unsignedBigInteger('ukuran')
                  ->comment('Ukuran file dalam bytes');

            // Status verifikasi dokumen oleh operator
            $table->enum('status_verifikasi', ['pending', 'diterima', 'ditolak'])
                  ->default('pending')
                  ->comment('Status verifikasi: pending, diterima, ditolak');

            // Catatan dari operator (alasan penolakan, dsb.)
            $table->text('catatan')->nullable()
                  ->comment('Catatan dari operator terkait dokumen ini');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonan_dokumen');
    }
};
