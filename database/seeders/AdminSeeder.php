<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PointWallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $admin = User::create([
                'name'            => 'Admin',
                'email'           => 'admin@ebookin.id',
                'password'        => bcrypt('admin123456'),
                'whatsapp_number' => '08100000000',
                'role'            => 'admin',
            ]);

            PointWallet::create([
                'user_id' => $admin->id,
                'balance' => 0,
            ]);
        });
    }
}
