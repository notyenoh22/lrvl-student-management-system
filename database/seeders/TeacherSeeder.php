<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            [
                'name' => 'Dr. Sarah Johnson',
                'email' => 'sarah.johnson@school.edu',
                'phone' => '+1-555-0101',
                'subject_specialization' => 'Mathematics',
                'years_of_experience' => 12,
                'bio' => 'PhD in Mathematics with 12 years of teaching experience. Specialized in Advanced Calculus and Linear Algebra.'
            ],
            [
                'name' => 'Prof. Michael Chen',
                'email' => 'michael.chen@school.edu',
                'phone' => '+1-555-0102',
                'subject_specialization' => 'Physics',
                'years_of_experience' => 8,
                'bio' => 'Masters in Physics. Passionate about making complex physics concepts accessible to students.'
            ],
            [
                'name' => 'Ms. Emily Rodriguez',
                'email' => 'emily.rodriguez@school.edu',
                'phone' => '+1-555-0103',
                'subject_specialization' => 'English Literature',
                'years_of_experience' => 6,
                'bio' => 'Specialized in British and American literature. Focus on critical thinking and analytical writing.'
            ]
        ];

        foreach ($teachers as $teacher) {
            Teacher::create($teacher);
        }
    }
}