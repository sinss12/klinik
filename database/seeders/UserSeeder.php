<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@klinik.com',
            'password' => Hash::make('admin123'),
            'role' => 'super_admin',
        ]);

        User::create([
            'name' => 'Admin Dokter',
            'email' => 'admindoctor@klinik.com',
            'password' => Hash::make('dokter123'),
            'role' => 'admin_doctor',
        ]);
    }
}
