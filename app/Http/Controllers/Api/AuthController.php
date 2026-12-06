<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AuthController extends BaseApiController
{
    /**
     * AD 1: Registrasi Jamaah.
     */
    public function register(Request $request): JsonResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => strtolower(trim($request->input('email')))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'alamat' => ['nullable', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['nullable', 'date'],
        ]);

        try {
            $result = DB::transaction(function () use ($validated) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'role' => 'jamaah',
                    'alamat' => $validated['alamat'] ?? null,
                    'no_telepon' => $validated['no_telepon'] ?? null,
                    'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                    'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                ]);

                $token = $user->createToken('auth_token')->plainTextToken;

                ActivityLogger::log($user->id, 'Registrasi akun jamaah', 'users', $user->id);

                return [
                    'user' => $user,
                    'token' => $token,
                ];
            });
        } catch (UniqueConstraintViolationException) {
            return $this->errorResponse('Email sudah terdaftar.', 422, [
                'email' => ['The email has already been taken.'],
            ]);
        }

        return $this->successResponse([
            'user' => $result['user'],
            'role' => $result['user']->role,
            'token' => $result['token'],
        ], 'Registrasi berhasil.', 201);
    }

    /**
     * AD 2: Login Pengguna (Admin / Jamaah).
     */
    public function login(Request $request): JsonResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => strtolower(trim($request->input('email')))]);
        }

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return $this->errorResponse('Email atau password salah.', 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        ActivityLogger::log($user->id, 'Login ke sistem', 'users', $user->id);

        return $this->successResponse([
            'user' => $user,
            'role' => $user->role,
            'redirect_target' => $user->role === 'admin' ? 'dashboard_admin' : 'halaman_jamaah',
            'token' => $token,
        ], 'Login berhasil.');
    }

    /**
     * Logout dan hapus token aktif.
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->currentAccessToken()?->delete();

        ActivityLogger::log($user->id, 'Logout dari sistem', 'users', $user->id);

        return $this->successResponse(null, 'Logout berhasil.');
    }

    /**
     * AD 18: Melihat data profil pengguna yang login.
     */
    public function profile(Request $request): JsonResponse
    {
        return $this->successResponse($request->user(), 'Data profil berhasil diambil.');
    }

    /**
     * AD 18: Memperbarui data profil pengguna yang login.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['nullable', 'date'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        ActivityLogger::log($user->id, 'Memperbarui profil', 'users', $user->id);

        return $this->successResponse($user->fresh(), 'Profil berhasil diperbarui.');
    }
}
