<?php

namespace App\Http\Requests\Operator;

use Illuminate\Foundation\Http\FormRequest;

class PeriksaAdministrasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Middleware role:operator handles access
    }

    public function rules(): array
    {
        return [
            'status'                              => ['required', 'string', 'in:lengkap,tidak_lengkap,pemeriksaan_administrasi'],
            'catatan_operator'                   => ['nullable', 'string', 'max:2000'],
            'verifikasi_dokumen'                  => ['nullable', 'array'],
            'verifikasi_dokumen.*.id'             => ['required_with:verifikasi_dokumen', 'integer', 'exists:permohonan_dokumen,id'],
            'verifikasi_dokumen.*.status_verifikasi' => ['required_with:verifikasi_dokumen', 'string', 'in:diterima,ditolak,pending'],
            'verifikasi_dokumen.*.catatan'        => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status pemeriksaan administrasi wajib dipilih.',
            'status.in'       => 'Status harus salah satu dari: lengkap, tidak_lengkap, pemeriksaan_administrasi.',
            'catatan_operator.max' => 'Catatan operator maksimal 2000 karakter.',
        ];
    }
}
