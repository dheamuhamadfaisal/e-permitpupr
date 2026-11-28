<?php

namespace App\Http\Requests\Petugas;

use Illuminate\Foundation\Http\FormRequest;

class SurveyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hasil_survey' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'hasil_survey.required' => 'Hasil survey wajib diisi.',
            'hasil_survey.max'      => 'Hasil survey maksimal 2000 karakter.',
        ];
    }
}
