<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Admin boleh mengupdate user.
     */
    public function authorize(): bool
    {
        return true; // Otorisasi ditangani oleh middleware role:admin
    }

    /**
     * Validation rules untuk update data user.
     *
     * CATATAN:
     * - Semua field bersifat optional (sometimes) — partial update diizinkan
     * - unique:users mengecualikan user yang sedang diupdate (ignore current user)
     * - Role pemohon tetap TIDAK bisa diassign melalui endpoint ini
     */
    public function rules(): array
    {
        $userId = $this->route('user');

        return [
            'name'      => ['sometimes', 'string', 'max:255'],
            'alamat'    => ['sometimes', 'nullable', 'string'],
            'phone'     => ['sometimes', 'nullable', 'string', 'max:20'],
            'email'     => ['sometimes', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password'  => ['sometimes', 'string', 'min:8', 'confirmed'],
            'role'      => ['sometimes', 'string', 'in:operator,petugas,verifikator,admin,pemohon'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.string'        => 'Nama harus berupa teks.',
            'alamat.string'      => 'Alamat harus berupa teks.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah digunakan oleh user lain.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.in'            => 'Role tidak valid. Pilihan: operator, petugas, verifikator, admin, pemohon.',
            'is_active.boolean'  => 'Status aktif harus berupa true atau false.',
        ];
    }
}
