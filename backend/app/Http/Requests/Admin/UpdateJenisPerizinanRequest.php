<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJenisPerizinanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Ditangani middleware role:admin
    }

    public function rules(): array
    {
        $id = $this->route('jenis_perizinan');

        return [
            'kode'           => ['sometimes', 'string', 'max:20', Rule::unique('jenis_perizinan', 'kode')->ignore($id)],
            'nama'           => ['sometimes', 'string', 'max:255'],
            'deskripsi'      => ['sometimes', 'nullable', 'string'],
            'persyaratan'                  => ['sometimes', 'nullable', 'array'],
            'persyaratan.*.nama'           => ['required', 'string', 'max:255'],
            'persyaratan.*.is_opsional'    => ['required', 'boolean'],
            'persyaratan.*.max_size_mb'    => ['required', 'integer', 'min:1', 'max:100'],
            'estimasi_waktu' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:365'],
            'max_file_size_mb' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:100'],
            'status'         => ['sometimes', 'nullable', 'string', 'in:aktif,nonaktif'],
            'logo'           => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.unique'            => 'Kode sudah digunakan oleh jenis perizinan lain.',
            'kode.max'               => 'Kode maksimal 20 karakter.',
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
