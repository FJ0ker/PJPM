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
        User::updateOrCreate(
            ['email' => 'admin@pjpm.com.my'],
            [
                'name' => 'Pentadbir PJPM',
                'password' => Hash::make('password123'), // Default password, change immediately after first login
            ]
        );
    }
}