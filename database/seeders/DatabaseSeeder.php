<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin SIKMA',
            'email' => 'admin@sikma.test',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        User::factory()->create([
            'name' => 'Ridwan Mahasiswa',
            'email' => 'mahasiswa@sikma.test',
            'role' => 'mahasiswa',
            'password' => bcrypt('password'),
        ]);

        User::factory()->create([
            'name' => 'Alumni SIKMA',
            'email' => 'alumni@sikma.test',
            'role' => 'alumni',
            'password' => bcrypt('password'),
        ]);
    }
}