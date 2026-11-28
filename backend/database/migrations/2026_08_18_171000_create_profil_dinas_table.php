<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_dinas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_dinas')->default('Dinas PUPR Kabupaten Garut');
            $table->string('sub_nama')->default('Dinas Pekerjaan Umum dan Penataan Ruang');
            $table->text('visi');
            $table->json('misi');
            $table->text('alamat');
            $table->string('telepon');
            $table->string('email');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_dinas');
    }
};
