<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserService
{
    /**
     * Autentikasi pengguna berdasarkan email dan password.
     * Mengembalikan objek User jika berhasil, null jika gagal.
     */
    public function authenticate(string $email, string $password): ?User
    {
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return null;
        }

        return $user;
    }

    /**
     * Buat token Sanctum baru untuk pengguna.
     * Mengembalikan string token plaintext.
     */
    public function createToken(User $user): string
    {
        return $user->createToken('auth_token')->plainTextToken;
    }

    /**
     * Cabut (revoke) token akses saat ini milik pengguna.
     */
    public function revokeToken(User $user): void
    {
        // Cabut token yang sedang digunakan untuk request ini
        $user->currentAccessToken()->delete();
    }
}
