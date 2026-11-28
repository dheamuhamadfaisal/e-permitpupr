<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Register masyarakat sebagai Pemohon.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'alamat' => $validated['alamat'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $role = Role::where('slug', 'pemohon')->firstOrFail();

        $user->roles()->attach($role->id);

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil.',
            'data' => [
                'user' => $user->load('roles'),
                'token' => $token,
            ],
        ], 201);
    }
    /**
 * Login user.
 */
public function login(Request $request): JsonResponse
{
    $validated = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $user = User::where('email', $validated['email'])->first();

    if (!$user || !password_verify($validated['password'], $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah.',
        ], 401);
    }

    $token = $user->createToken('auth-token')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'Login berhasil.',
        'data' => [
            'user' => $user->load('roles'),
            'token' => $token,
        ],
    ]);
}
/**
 * Mendapatkan data user yang sedang login.
 */
public function me(Request $request): JsonResponse
{
    $user = $request->user()->load('roles');

    return response()->json([
        'success' => true,
        'message' => 'Data user berhasil diambil.',
        'data' => [
            'user' => $user,
        ],
    ]);
}
/**
 * Logout user yang sedang login.
 */
public function logout(Request $request): JsonResponse
{
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'success' => true,
        'message' => 'Logout berhasil.',
    ]);
}

/**
 * Login dengan Google
 */
public function googleLogin(Request $request): JsonResponse
{
    $validated = $request->validate([
        'email' => ['required', 'email'],
        'name' => ['required', 'string'],
        'google_id' => ['required', 'string'],
        'avatar' => ['nullable', 'string'],
    ]);

    $user = User::where('email', $validated['email'])->first();

    if ($user) {
        if (!$user->google_id) {
            $user->google_id = $validated['google_id'];
            $user->save();
        }
    } else {
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'google_id' => $validated['google_id'],
            'phone' => '-',
            'alamat' => '-',
            'password' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(24)),
        ]);
        $role = Role::where('slug', 'pemohon')->firstOrFail();
        $user->roles()->attach($role->id);
    }

    $token = $user->createToken('auth-token')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'Login berhasil.',
        'data' => [
            'user' => $user->load('roles'),
            'token' => $token,
        ],
    ]);
}
}