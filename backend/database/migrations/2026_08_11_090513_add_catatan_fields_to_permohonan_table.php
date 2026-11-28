<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan field catatan & penanggung jawab untuk Operator dan Petugas.
     */
    public function up(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            // Operator fields
            $table->foreignId('operator_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->text('catatan_operator')->nullable()->after('keterangan')->comment('Catatan hasil pemeriksaan administrasi oleh Operator');

            // Petugas fields
            $table->foreignId('petugas_id')->nullable()->after('operator_id')->constrained('users')->nullOnDelete();
            $table->text('catatan_teknis')->nullable()->after('catatan_operator')->comment('Catatan pemeriksaan teknis oleh Petugas');
            $table->text('hasil_survey')->nullable()->after('catatan_teknis')->comment('Hasil survey lapangan oleh Petugas');
            $table->text('rekomendasi_petugas')->nullable()->after('hasil_survey')->comment('Rekomendasi teknis oleh Petugas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->dropForeign(['operator_id']);
            $table->dropForeign(['petugas_id']);
            $table->dropColumn([
                'operator_id',
                'catatan_operator',
                'petugas_id',
                'catatan_teknis',
                'hasil_survey',
                'rekomendasi_petugas',
            ]);
        });
    }
};
