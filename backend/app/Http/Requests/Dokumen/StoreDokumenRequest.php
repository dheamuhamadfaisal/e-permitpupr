<?php

namespace App\Http\Requests\Dokumen;

use Illuminate\Foundation\Http\FormRequest;

class StoreDokumenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Ownership dicek di controller
    }

    /**
     * Validasi upload dokumen persyaratan.
     *
     * Tipe file yang diizinkan dilonggarkan agar mendukung gambar dan format DWG/SHP.
     * Ukuran maksimal file disesuaikan menjadi 30 MB (30720 KB).
     */
    public function rules(): array
    {
        $permohonan = $this->route('permohonan');
        $maxSizeKb = 30720; // Default 30 MB fallback

        if ($permohonan && $permohonan->jenisPerizinan) {
            $persyaratan = $permohonan->jenisPerizinan->persyaratan ?? [];
            $jenisDokumen = $this->input('jenis_dokumen');
            
            foreach ($persyaratan as $p) {
                if (is_array($p) && isset($p['nama']) && $p['nama'] === $jenisDokumen) {
                    if (isset($p['max_size_mb'])) {
                        $maxSizeKb = intval($p['max_size_mb']) * 1024;
                    }
                    break;
                }
            }
        }

        return [
            'jenis_dokumen' => ['required', 'string', 'max:500'],
            'file'          => [
                'required_without:link_url',
                'file',
                "max:{$maxSizeKb}",
            ],
            'link_url'      => [
                'required_without:file',
                'url',
                'max:500'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_dokumen.required' => 'Jenis dokumen wajib diisi.',
            'jenis_dokumen.max'      => 'Jenis dokumen maksimal 500 karakter.',
            'file.required_without'  => 'Anda harus memilih file dokumen atau mengisi link Google Drive.',
            'file.file'              => 'Upload harus berupa file.',
            'file.max'               => 'Ukuran file melebihi batas maksimal yang diizinkan untuk dokumen ini.',
            'link_url.required_without' => 'Anda harus mengisi link Google Drive atau memilih file.',
            'link_url.url'           => 'Format link Google Drive tidak valid.',
        ];
    }
}
