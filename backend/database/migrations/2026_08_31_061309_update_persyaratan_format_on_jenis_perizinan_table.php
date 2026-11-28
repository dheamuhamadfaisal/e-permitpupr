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
        $jenisPerizinans = DB::table('jenis_perizinan')->get();

        foreach ($jenisPerizinans as $jp) {
            $persyaratan = json_decode($jp->persyaratan, true);
            $newPersyaratan = [];

            if (is_array($persyaratan)) {
                foreach ($persyaratan as $item) {
                    if (is_string($item)) {
                        $isOpsional = stripos($item, 'opsional') !== false;
                        $namaClean = trim(str_ireplace(['(opsional)', 'opsional'], '', $item));
                        // Buang spasi, strip, tanda kurung yang tersisa
                        $namaClean = trim($namaClean, ' -()');
                        $newPersyaratan[] = [
                            'nama' => $namaClean,
                            'is_opsional' => $isOpsional,
                            'max_size_mb' => $jp->max_file_size_mb ?? 5
                        ];
                    } else {
                        // Already an object or other type
                        $newPersyaratan[] = $item;
                    }
                }
            }

            DB::table('jenis_perizinan')
                ->where('id', $jp->id)
                ->update(['persyaratan' => json_encode($newPersyaratan)]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $jenisPerizinans = DB::table('jenis_perizinan')->get();

        foreach ($jenisPerizinans as $jp) {
            $persyaratan = json_decode($jp->persyaratan, true);
            $oldPersyaratan = [];

            if (is_array($persyaratan)) {
                foreach ($persyaratan as $item) {
                    if (is_array($item) && isset($item['nama'])) {
                        $nama = $item['nama'];
                        if (!empty($item['is_opsional'])) {
                            $nama .= ' (Opsional)';
                        }
                        $oldPersyaratan[] = $nama;
                    } else {
                        $oldPersyaratan[] = is_string($item) ? $item : json_encode($item);
                    }
                }
            }

            DB::table('jenis_perizinan')
                ->where('id', $jp->id)
                ->update(['persyaratan' => json_encode($oldPersyaratan)]);
        }
    }
};
