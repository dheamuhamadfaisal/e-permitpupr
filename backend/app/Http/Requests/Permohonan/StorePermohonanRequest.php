<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePermohonanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Ditangani middleware role:pemohon
    }

    /**
     * Validasi pembuatan permohonan baru.
     *
     * ATURAN KEAMANAN:
     * - user_id TIDAK diterima dari request (diambil dari token)
     * - nomor_permohonan TIDAK diterima dari request (dibuat otomatis)
     * - status TIDAK diterima dari request (selalu dimulai dari 'draft')
     * - jenis_perizinan_id harus ada dan dalam status 'aktif'
     */
    public function rules(): array
    {
        return [
            'jenis_perizinan_id' => [
                'required',
                'integer',
                Rule::exists('jenis_perizinan', 'id')->where('status', 'aktif'),
            ],
            'krk_terkait_id'    => ['nullable', 'integer', 'exists:permohonan,id'],
            'nama_perusahaan'   => ['nullable', 'string', 'max:255'],
            'nama_direktur'     => ['nullable', 'string', 'max:255'],
            'no_hp_penanggung_jawab' => ['nullable', 'string', 'max:20'],
            'rencana_kegiatan'  => ['nullable', 'string', 'max:255'],
            'alamat_lengkap'   => ['nullable', 'string', 'max:1000'],
            'luas_area'        => ['nullable', 'string', 'max:100'],
            'keterangan'       => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_perizinan_id.required' => 'Jenis perizinan wajib dipilih.',
            'jenis_perizinan_id.exists'   => 'Jenis perizinan tidak ditemukan atau tidak sedang aktif.',
            'keterangan.max'              => 'Keterangan maksimal 2000 karakter.',
        ];
    }
}
