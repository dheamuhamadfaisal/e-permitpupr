<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah enum menjadi varchar agar tidak terjadi Data Truncated saat menambahkan status baru
        DB::statement("ALTER TABLE permohonan MODIFY status VARCHAR(50) NOT NULL DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu direvert ke ENUM karena string lebih fleksibel
    }
};
