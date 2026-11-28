<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdatePasswordRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * GET /api/profile
     *
     * Menampilkan data profil user yang sedang login beserta role-nya.
     * Dapat diakses oleh semua role (pemohon, operator, petugas, verifikator, admin).
     */
    public function show(\Illuminate\Http\Request $request): JsonResponse
    {
        $user = $request->user()->load('roles');

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diambil.',
            'data'    => ['user' => $user],
        ]);
    }

    /**
     * PUT /api/profile
     *
     * Mengupdate profil user yang sedang login.
     * Field yang dapat diubah: name, nik, phone, email.
     *
     * ATURAN KEAMANAN:
     * - Role TIDAK dapat diubah melalui endpoint ini
     * - is_active TIDAK dapat diubah sendiri oleh user
     * - Validasi unique mengecualikan user sendiri
     */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();

        DB::beginTransaction();

        try {
            // Hanya update field yang dikirim (partial update)
            if ($request->filled('name'))  $user->name  = $request->name;
            if ($request->filled('phone')) $user->phone = $request->phone;
            if ($request->filled('email')) $user->email = $request->email;

            // Alamat boleh diupdate
            if ($request->has('alamat')) {
                $user->alamat = $request->alamat;
            }

            $user->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil diperbarui.',
                'data'    => ['user' => $user->fresh('roles')],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui profil.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * PUT /api/profile/password
     *
     * Mengganti password user yang sedang login.
     *
     * ATURAN:
     * - Harus mengirimkan current_password yang benar
     * - Password baru tidak boleh sama dengan password lama
     * - Setelah ganti password, seluruh token lain akan dihapus (force logout semua device)
     *   kecuali token yang sedang digunakan saat ini.
     */
    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {
        $user = $request->user();

        DB::beginTransaction();

        try {
            $user->password = Hash::make($request->password);
            $user->save();

            // Hapus semua token lain kecuali token yang sedang digunakan saat ini
            // Ini memaksa logout di semua device lain demi keamanan
            $user->tokens()
                 ->where('id', '!=', $user->currentAccessToken()->id)
                 ->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diubah. Semua sesi lain telah diakhiri.',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah password.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * POST /api/profile/avatar
     * Upload / Ganti Foto Profil User
     */
    public function uploadAvatar(\Illuminate\Http\Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,jpg,png|max:5120',
        ]);

        $user = $request->user();

        if ($user->avatar) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->avatar = $path;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Foto profil berhasil diperbarui.',
            'data'    => ['user' => $user->fresh('roles')],
        ]);
    }
}
