<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProfilDinas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilDinasController extends Controller
{
    /**
     * GET /api/profil-dinas
     * Public / Auth endpoint
     */
    public function show(): JsonResponse
    {
        $profil = ProfilDinas::first() ?? ProfilDinas::create([
            'nama_dinas' => 'Dinas PUPR Kabupaten Garut',
            'sub_nama'   => 'Dinas Pekerjaan Umum dan Penataan Ruang',
            'visi'       => 'Terwujudnya Infrastruktur Pekerjaan Umum dan Penataan Ruang yang Berkualitas dalam Mendukung Kabupaten Garut Bermartabat, Nyaman dan Sejahtera',
            'misi'       => [
                'Meningkatkan kualitas aparatur sipil negara yang profesional dan beretika.',
                'Meningkatkan tata kelola organisasi dalam perencanaan, pelaksanaan dan pengawasan yang terpadu dan tepat sasaran.',
                'Mewujudkan infrastruktur jalan, permukiman, sumber daya air, bangunan, yang berkualitas dan memadai dengan berbasis penataan ruang.',
                'Meningkatkan kualitas dan kuantitas sarana penunjang sumber daya manusia dan infrastruktur.',
            ],
            'alamat'     => 'Jl. Raya Samarang No.117, Sukagalih, Kec. Tarogong Kidul, Kabupaten Garut, Jawa Barat 44151',
            'telepon'    => '(0262) 233730',
            'email'      => 'pupr@garutkab.go.id',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profil dinas berhasil diambil.',
            'data'    => ['profil' => $profil],
        ]);
    }

    /**
     * POST /api/operator/profil-dinas
     * Operator / Bagian Umum update Profil Dinas
     */
    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'nama_dinas' => 'sometimes|required|string|max:255',
            'sub_nama'   => 'sometimes|required|string|max:255',
            'visi'       => 'sometimes|required|string',
            'misi'       => 'sometimes|required|array',
            'alamat'     => 'sometimes|required|string',
            'telepon'    => 'sometimes|required|string',
            'email'      => 'sometimes|required|email',
            'foto'       => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
        ]);

        $profil = ProfilDinas::first() ?? new ProfilDinas();

        if ($request->hasFile('foto')) {
            if ($profil->foto) {
                Storage::disk('public')->delete($profil->foto);
            }
            $profil->foto = $request->file('foto')->store('profil_dinas', 'public');
        }

        if ($request->filled('nama_dinas')) $profil->nama_dinas = $request->nama_dinas;
        if ($request->filled('sub_nama'))   $profil->sub_nama   = $request->sub_nama;
        if ($request->filled('visi'))       $profil->visi       = $request->visi;
        if ($request->has('misi'))          $profil->misi       = $request->misi;
        if ($request->filled('alamat'))     $profil->alamat     = $request->alamat;
        if ($request->filled('telepon'))    $profil->telepon    = $request->telepon;
        if ($request->filled('email'))      $profil->email      = $request->email;

        $profil->save();

        return response()->json([
            'success' => true,
            'message' => 'Profil dinas berhasil diperbarui.',
            'data'    => ['profil' => $profil],
        ]);
    }
}
