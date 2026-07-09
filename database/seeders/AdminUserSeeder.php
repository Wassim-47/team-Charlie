<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@randottravel.co.uk')],
            [
                'name' => env('ADMIN_NAME', 'Randot Admin'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'Admin@123456')),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}