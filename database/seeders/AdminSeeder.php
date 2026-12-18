<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'maidugujeandedieu600@gmail.com'],
            [
                'name' => 'Maidugu Jean de Dieu',
                'phone' => '+234 802 900 1124',
                'department' => 'Administration',
                'office' => 'Student Affairs — Property Desk',
                'role' => UserRole::SUPER,
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
            ]
        );
    }
}

