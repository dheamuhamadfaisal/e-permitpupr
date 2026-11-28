<?php

namespace App\Http\Requests\Verifikator;

use Illuminate\Foundation\Http\FormRequest;

class VerifikasiKeputusanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'keputusan'          => ['required', 'string', 'in:setujui,tolak,revisi'],
            'catatan_verifikator'=> ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'keputusan.required' => 'Keputusan verifikasi (setujui/tolak/revisi) wajib diisi.',
            'keputusan.in'       => 'Keputusan harus salah satu dari: setujui, tolak, revisi.',
            'catatan_verifikator.max' => 'Catatan verifikator maksimal 2000 karakter.',
        ];
    }
}
