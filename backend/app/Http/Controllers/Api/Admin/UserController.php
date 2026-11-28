<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * GET /api/admin/users
     *
     * Daftar semua user dengan role dan filter opsional.
     * Filter: ?role=operator&is_active=1&search=nama
     */
    public function index(Request $request): JsonResponse
    {
        $query = User::with('roles');

        // Filter berdasarkan role slug
        if ($request->filled('role')) {
            $query->whereHas('roles', fn($q) => $q->where('slug', $request->role));
        }

        // Filter berdasarkan status aktif
        if ($request->has('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        // Filter pencarian: nama atau email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Daftar user berhasil diambil.',
            'data'    => $users,
        ]);
    }

    /**
     * GET /api/admin/users/{id}
     *
     * Detail satu user beserta role-nya.
     */
    public function show(User $user): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail user berhasil diambil.',
            'data'    => ['user' => $user->load('roles')],
        ]);
    }

    /**
     * POST /api/admin/users
     *
     * Membuat user internal baru (operator/petugas/verifikator/admin).
     * Role pemohon TIDAK dapat dibuat melalui endpoint ini.
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $user = User::create([
                'name'      => $request->name,
                'alamat'    => $request->alamat,
                'nik'       => $request->nik,
                'phone'     => $request->phone,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
                'is_active' => $request->is_active ?? true,
            ]);

            $role = Role::where('slug', $request->role)->firstOrFail();
            $user->roles()->attach($role->id);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dibuat.',
                'data'    => ['user' => $user->load('roles')],
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat user.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * PUT /api/admin/users/{id}
     *
     * Update data user: nama, nik, phone, email, password, role, is_active.
     * Semua field bersifat opsional (partial update).
     */
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        DB::beginTransaction();

        try {
            // Update field yang dikirim saja
            if ($request->filled('name'))  $user->name  = $request->name;
            if ($request->filled('alamat')) $user->alamat = $request->alamat;
            if ($request->filled('nik'))   $user->nik   = $request->nik;
            if ($request->filled('phone')) $user->phone = $request->phone;
            if ($request->filled('email')) $user->email = $request->email;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            if ($request->has('is_active')) {
                $user->is_active = filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN);
            }

            $user->save();

            // Ganti role jika disertakan
            if ($request->filled('role')) {
                $role = Role::where('slug', $request->role)->firstOrFail();
                // sync: hapus semua role lama, pasang role baru
                $user->roles()->sync([$role->id]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil diperbarui.',
                'data'    => ['user' => $user->fresh('roles')],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui user.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * DELETE /api/admin/users/{id}
     *
     * Menghapus user beserta seluruh relasinya.
     * Admin tidak dapat menghapus dirinya sendiri.
     */
    public function destroy(Request $request, User $user): JsonResponse
    {
        // Admin tidak boleh menghapus dirinya sendiri
        if ($request->user()->id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun Anda sendiri.',
            ], 403);
        }

        DB::beginTransaction();

        try {
            $user->roles()->detach();   // hapus relasi pivot role_user
            $user->tokens()->delete();  // hapus semua sanctum token
            $user->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus.',
            ]);

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            if ($e->getCode() === '23000') {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun ini tidak bisa dihapus karena memiliki riwayat aktivitas di dalam sistem (misal: pernah membuat atau memproses permohonan). Silakan nonaktifkan akun ini melalui fitur Edit jika diperlukan.',
                ], 400);
            }
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus user.',
                'errors'  => ['exception' => $e->getMessage()],
            ], 500);
        }
    }
}
