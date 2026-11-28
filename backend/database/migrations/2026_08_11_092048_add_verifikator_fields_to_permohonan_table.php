<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan field verifikator dan catatan keputusan Verifikator (Kabid/Kadis).
     */
    public function up(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->foreignId('verifikator_id')->nullable()->after('petugas_id')->constrained('users')->nullOnDelete();
            $table->text('catatan_verifikator')->nullable()->after('rekomendasi_petugas')->comment('Catatan atau alasan keputusan oleh Verifikator (Kabid/Kadis)');
            $table->timestamp('tanggal_keputusan')->nullable()->after('catatan_verifikator')->comment('Waktu keputusan verifikasi ditetapkan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->dropForeign(['verifikator_id']);
            $table->dropColumn([
                'verifikator_id',
                'catatan_verifikator',
                'tanggal_keputusan',
            ]);
        });
    }
};
