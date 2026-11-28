<?php

namespace App\Http\Requests\Petugas;

use Illuminate\Foundation\Http\FormRequest;

class PemeriksaanTeknisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'catatan_teknis' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'catatan_teknis.required' => 'Catatan pemeriksaan teknis wajib diisi.',
            'catatan_teknis.max'      => 'Catatan pemeriksaan teknis maksimal 2000 karakter.',
        ];
    }
}
