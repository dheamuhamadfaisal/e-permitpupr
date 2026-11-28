<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    /**
     * User yang sedang login boleh update profilnya sendiri.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules untuk update profil pemohon.
     *
     * ATURAN PENTING:
     * - Semua field bersifat optional (partial update)
     * - Alamat bersifat opsional
     * - Email harus unik kecuali milik user sendiri
     * - Role TIDAK boleh diubah melalui endpoint ini
     */
    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'name'  => ['sometimes', 'string', 'max:255'],
            'alamat' => ['sometimes', 'nullable', 'string'],
            'phone' => ['sometimes', 'string', 'min:10', 'max:13'],
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.string'   => 'Nama harus berupa teks.',
            'alamat.string' => 'Alamat harus berupa teks.',
            'email.email'   => 'Format email tidak valid.',
            'email.unique'  => 'Email sudah digunakan oleh user lain.',
            'phone.string'  => 'Nomor HP harus berupa teks.',
            'phone.min'     => 'Nomor HP minimal 10 digit.',
            'phone.max'     => 'Nomor HP maksimal 13 digit.',
        ];
    }
}
