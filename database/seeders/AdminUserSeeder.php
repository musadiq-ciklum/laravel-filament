<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Create the dummy admin for local development (see README). Safe to run more than once.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['UserEmail' => 'admin@admin.com'],
            [
                'Username' => 'Super Admin',
                'UserPwd' => Hash::make('password'),
                'is_admin' => true,
            ],
        );
    }
}
