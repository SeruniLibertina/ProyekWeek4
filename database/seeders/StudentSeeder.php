<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil user dengan role student
        $studentUser = User::where('role', 'student')->first();
        
        if ($studentUser) {
            Student::create([
                'user_id' => $studentUser->user_id,
                'entry_year' => 2024
            ]);
        }

        // Tambahkan lebih banyak data student jika diperlukan
        $additionalStudents = [
            [
                'full_name' => 'Siti Nurhaliza',
                'username' => 'siti',
                'entry_year' => 2023
            ],
            [
                'full_name' => 'Ahmad Wijaya',
                'username' => 'ahmad',
                'entry_year' => 2024
            ],
        ];

        foreach ($additionalStudents as $studentData) {
            $user = User::create([
                'full_name' => $studentData['full_name'],
                'username' => $studentData['username'],
                'password' => bcrypt('password'),
                'role' => 'student',
            ]);

            Student::create([
                'user_id' => $user->user_id,
                'entry_year' => $studentData['entry_year']
            ]);
        }
    }
}