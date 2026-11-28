<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel audit trail permohonan.
     * Setiap perubahan status wajib dicatat di sini:
     * siapa, melakukan apa, kapan, dari status apa, menjadi status apa.
     */
    public function up(): void
    {
        Schema::create('permohonan_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('permohonan_id')
                  ->constrained('permohonan')
                  ->cascadeOnDelete();

            // User yang melakukan perubahan status
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Status sebelum perubahan (null jika baru dibuat)
            $table->string('status_lama')->nullable()
                  ->comment('Status sebelum perubahan');

            // Status setelah perubahan
            $table->string('status_baru')
                  ->comment('Status setelah perubahan');

            // Catatan dari user yang melakukan perubahan
            $table->text('catatan')->nullable()
                  ->comment('Catatan atau alasan perubahan status');

            // Hanya created_at, tidak ada updated_at (history bersifat immutable)
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonan_histories');
    }
};
