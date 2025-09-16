<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat user Admin pertama
        User::create([
            'full_name' => 'Administrator',
            'username'  => 'admin',
            'password'  => Hash::make('password'), // Ganti 'password' dengan password yang aman
            'role'      => 'admin',
        ]);

        // (Opsional) Membuat user Mahasiswa untuk testing
        User::create([
            'full_name' => 'Budi Siswanto',
            'username'  => 'budi',
            'password'  => Hash::make('password'),
            'role'      => 'student',
        ]);
    }
}