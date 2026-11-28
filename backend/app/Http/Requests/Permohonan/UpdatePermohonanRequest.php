<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePermohonanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Ownership dicek di controller
    }

    /**
     * Validasi update permohonan oleh pemohon.
     *
     * Pemohon hanya dapat mengubah:
     * - jenis_perizinan_id (ganti jenis perizinan)
     * - keterangan (catatan tambahan)
     *
     * Field yang TIDAK dapat diubah oleh pemohon:
     * - user_id         → dari token
     * - nomor_permohonan → generated
     * - status          → dikontrol sistem workflow
     * - tanggal_pengajuan → diset otomatis saat submit
     */
    public function rules(): array
    {
        return [
            'jenis_perizinan_id' => [
                'sometimes',
                'integer',
                Rule::exists('jenis_perizinan', 'id')->where('status', 'aktif'),
            ],
            'krk_terkait_id'    => ['sometimes', 'nullable', 'integer', 'exists:permohonan,id'],
            'nama_perusahaan'   => ['sometimes', 'nullable', 'string', 'max:255'],
            'nama_direktur'     => ['sometimes', 'nullable', 'string', 'max:255'],
            'no_hp_penanggung_jawab' => ['sometimes', 'nullable', 'string', 'max:20'],
            'rencana_kegiatan'  => ['sometimes', 'nullable', 'string', 'max:255'],
            'alamat_lengkap'   => ['sometimes', 'nullable', 'string', 'max:1000'],
            'luas_area'        => ['sometimes', 'nullable', 'string', 'max:100'],
            'keterangan' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_perizinan_id.exists' => 'Jenis perizinan tidak ditemukan atau tidak sedang aktif.',
            'keterangan.max'            => 'Keterangan maksimal 2000 karakter.',
        ];
    }
}
