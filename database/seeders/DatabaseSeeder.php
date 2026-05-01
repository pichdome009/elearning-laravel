<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@elearning.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Teachers
        $teachers = [];
        $teacherData = [
            ['name' => 'Dr. Sarah Chen',    'email' => 'sarah@elearning.com'],
            ['name' => 'Prof. James Wilson','email' => 'james@elearning.com'],
            ['name' => 'Ms. Amara Osei',    'email' => 'amara@elearning.com'],
        ];

        foreach ($teacherData as $t) {
            $teachers[] = User::create([
                'name'     => $t['name'],
                'email'    => $t['email'],
                'password' => Hash::make('password'),
                'role'     => 'teacher',
                'bio'      => fake()->sentence(10),
            ]);
        }

        // Students
        $students = [];
        for ($i = 1; $i <= 15; $i++) {
            $students[] = User::create([
                'name'     => fake()->name(),
                'email'    => "student{$i}@elearning.com",
                'password' => Hash::make('password'),
                'role'     => 'student',
            ]);
        }

        // Courses
        $categories = ['Programming', 'Design', 'Business', 'Marketing', 'Science'];
        $levels     = ['beginner', 'intermediate', 'advanced'];
        $courseTitles = [
            'Introduction to Laravel', 'Advanced JavaScript', 'UI/UX Fundamentals',
            'Python for Beginners', 'Digital Marketing Basics', 'React from Zero to Hero',
            'Business Strategy 101', 'Data Science Essentials', 'CSS Mastery',
            'Mobile App Development',
        ];

        $courses = [];
        foreach ($courseTitles as $i => $title) {
            $courses[] = Course::create([
                'user_id'     => $teachers[array_rand($teachers)]->id,
                'title'       => $title,
                'description' => fake()->paragraph(3),
                'category'    => $categories[array_rand($categories)],
                'level'       => $levels[array_rand($levels)],
                'price'       => fake()->randomElement([0, 9.99, 19.99, 29.99, 49.99]),
                'status'      => 'published',
            ]);
        }

        // Enrollments
        foreach ($students as $student) {
            $randomCourses = array_rand($courses, rand(1, 4));
            if (!is_array($randomCourses)) $randomCourses = [$randomCourses];

            foreach ($randomCourses as $idx) {
                Enrollment::create([
                    'user_id'     => $student->id,
                    'course_id'   => $courses[$idx]->id,
                    'enrolled_at' => now()->subDays(rand(1, 60)),
                ]);
            }
        }
    }
}