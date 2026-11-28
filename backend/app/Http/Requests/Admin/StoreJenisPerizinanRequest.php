<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreJenisPerizinanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Ditangani middleware role:admin
    }

    public function rules(): array
    {
        return [
            'kode'           => ['required', 'string', 'max:20', 'unique:jenis_perizinan,kode'],
            'nama'           => ['required', 'string', 'max:255'],
            'deskripsi'      => ['nullable', 'string'],
            'persyaratan'                  => ['nullable', 'array'],
            'persyaratan.*.nama'           => ['required', 'string', 'max:255'],
            'persyaratan.*.is_opsional'    => ['required', 'boolean'],
            'persyaratan.*.max_size_mb'    => ['required', 'integer', 'min:1', 'max:100'],
            'estimasi_waktu' => ['nullable', 'integer', 'min:1', 'max:365'],
            'max_file_size_mb' => ['nullable', 'integer', 'min:1', 'max:100'],
            'status'         => ['nullable', 'string', 'in:aktif,nonaktif'],
            'logo'           => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required'          => 'Kode jenis perizinan wajib diisi.',
            'kode.unique'            => 'Kode sudah digunakan.',
            'kode.max'               => 'Kode maksimal 20 karakter.',
            'nama.required'          => 'Nama jenis perizinan wajib diisi.',
            'persyaratan.array'      => 'Persyaratan harus berupa array.',
            'persyaratan.*.string'   => 'Setiap persyaratan harus berupa teks.',
            'estimasi_waktu.integer' => 'Estimasi waktu harus berupa angka hari.',
            'estimasi_waktu.min'     => 'Estimasi waktu minimal 1 hari.',
            'estimasi_waktu.max'     => 'Estimasi waktu maksimal 365 hari.',
            'status.in'              => 'Status harus aktif atau nonaktif.',
            'logo.image'             => 'Logo harus berupa gambar.',
            'logo.mimes'             => 'Logo harus berformat jpeg, png, atau jpg.',
            'logo.max'               => 'Ukuran logo maksimal 2MB.',
        ];
    }
}
