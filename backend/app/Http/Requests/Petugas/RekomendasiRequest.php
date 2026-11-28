<?php

namespace App\Http\Requests\Petugas;

use Illuminate\Foundation\Http\FormRequest;

class RekomendasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rekomendasi_petugas' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rekomendasi_petugas.required' => 'Rekomendasi teknis wajib diisi.',
            'rekomendasi_petugas.max'      => 'Rekomendasi teknis maksimal 2000 karakter.',
        ];
    }
}
