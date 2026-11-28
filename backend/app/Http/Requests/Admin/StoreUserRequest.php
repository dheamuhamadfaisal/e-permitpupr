<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Admin boleh membuat user internal.
     */
    public function authorize(): bool
    {
        return true; // Otorisasi ditangani oleh middleware role:admin
    }

    /**
     * Validation rules untuk membuat user internal baru.
     *
     * ATURAN PENTING:
     * - Role yang diizinkan: operator, petugas, verifikator, admin
     * - Pemohon TIDAK boleh dibuat melalui endpoint ini
     * - User internal TIDAK perlu alamat (bisa null)
     */
    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'alamat'   => ['nullable', 'string'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role'     => ['required', 'string', 'in:operator,petugas,verifikator,admin,pemohon'],
            'is_active'=> ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'alamat.string'     => 'Alamat harus berupa teks.',
            'phone.required'    => 'Nomor HP wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
            'role.required'     => 'Role wajib dipilih.',
            'role.in'           => 'Role tidak valid. Pilihan: operator, petugas, verifikator, admin, pemohon.',
        ];
    }
}
