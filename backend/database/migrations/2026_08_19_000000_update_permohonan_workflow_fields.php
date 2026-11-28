<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            if (!Schema::hasColumn('permohonan', 'percobaan_revisi')) {
                $table->tinyInteger('percobaan_revisi')->default(0)->after('status');
            }
            if (!Schema::hasColumn('permohonan', 'catatan_penolakan')) {
                $table->text('catatan_penolakan')->nullable()->after('percobaan_revisi');
            }
            if (!Schema::hasColumn('permohonan', 'field_bermasalah')) {
                $table->text('field_bermasalah')->nullable()->after('catatan_penolakan');
            }
            if (!Schema::hasColumn('permohonan', 'krk_terkait_id')) {
                $table->foreignId('krk_terkait_id')->nullable()->after('jenis_perizinan_id')->constrained('permohonan')->nullOnDelete();
            }
            if (!Schema::hasColumn('permohonan', 'file_surat_terbit')) {
                $table->string('file_surat_terbit')->nullable()->after('catatan_verifikator');
            }
        });
    }

    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->dropForeign(['krk_terkait_id']);
            $table->dropColumn([
                'percobaan_revisi',
                'catatan_penolakan',
                'field_bermasalah',
                'krk_terkait_id',
                'file_surat_terbit',
            ]);
        });
    }
};
