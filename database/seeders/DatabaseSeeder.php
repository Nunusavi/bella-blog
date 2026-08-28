<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bellatrainingcenter.com'],
            [
                'name' => 'Bella Admin',
                'email' => 'admin@bellatrainingcenter.com',
                'password' => Hash::make('bella2026'),
                'email_verified_at' => now(),
            ]
        );
    }
}
