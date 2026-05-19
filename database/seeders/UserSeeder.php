<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin',          'email' => 'admin@donasidarah.com',   'password' => Hash::make('admin123'),   'role' => 'admin']);
        User::create(['name' => 'Budi Santoso',   'email' => 'donor@donasidarah.com',   'password' => Hash::make('donor123'),   'role' => 'donor']);
        User::create(['name' => 'Siti Rahayu',    'email' => 'pencari@donasidarah.com', 'password' => Hash::make('pencari123'), 'role' => 'pencari']);
    }
}
