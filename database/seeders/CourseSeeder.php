<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'course_name' => 'Pemrograman Web',
                'credits' => 3
            ],
            [
                'course_name' => 'Basis Data',
                'credits' => 3
            ],
            [
                'course_name' => 'Struktur Data',
                'credits' => 3
            ],
            [
                'course_name' => 'Algoritma',
                'credits' => 2
            ],
            [
                'course_name' => 'Jaringan Komputer',
                'credits' => 3
            ]
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}