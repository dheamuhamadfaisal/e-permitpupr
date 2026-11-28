<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePasswordRequest extends FormRequest
{
    /**
     * User yang sedang login boleh ganti passwordnya sendiri.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules untuk ganti password.
     *
     * ATURAN:
     * - current_password wajib diisi dan harus cocok dengan password lama
     * - password baru wajib minimal 8 karakter
     * - password_confirmation wajib cocok dengan password baru
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required'         => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required'                 => 'Password baru wajib diisi.',
            'password.min'                      => 'Password baru minimal 8 karakter.',
            'password.confirmed'                => 'Konfirmasi password baru tidak cocok.',
            'password.different'                => 'Password baru tidak boleh sama dengan password saat ini.',
        ];
    }
}
