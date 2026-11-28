<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@anneta.cloud'],
            [
                'name' => 'ANNETA Administrator',
                'password' => Hash::make('AnnetaAdmin2026!'),
                'email_verified_at' => now(),
            ]
        );
    }
}
