<?php

namespace App\Services;

use App\Models\User;
use App\Models\PointWallet;
use Illuminate\Support\Facades\DB;

class AuthService
{
    /**
     * Register user baru dan buat point wallet secara atomic.
     * Jika salah satu gagal, keduanya di-rollback.
     */
    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name'            => $data['name'],
                'email'           => $data['email'],
                'password'        => $data['password'], // sudah di-hash via cast
                'whatsapp_number' => $data['whatsapp_number'],
                'role'            => 'user',
            ]);

            // Buat wallet kosong secara otomatis saat register
            PointWallet::create([
                'user_id' => $user->id,
                'balance' => 0,
            ]);

            return $user;
        });
    }

    /**
     * Tentukan redirect URL berdasarkan role setelah login.
     */
    public function redirectAfterLogin(User $user): string
    {
        return $user->isAdmin() ? route('admin.dashboard') : route('user.dashboard');
    }
}
