<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@grid.test'],
            [
                'name' => 'Admin Grid',
                'role' => 'admin',
                'password' => '1234567',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@grid.test'],
            [
                'name' => 'Ridwan Nur',
                'role' => 'mahasiswa',
                'password' => '1234567',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'alumni@grid.test'],
            [
                'name' => 'Alumni Kemakom',
                'role' => 'alumni',
                'password' => '1234567',
                'email_verified_at' => now(),
            ]
        );
    }
}