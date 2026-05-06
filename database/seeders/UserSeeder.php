<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@lms.com',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        // Instructor
        User::factory()->create([
            'name' => 'Instructor User',
            'email' => 'instructor@lms.com',
            'role' => 'instructor',
            'password' => bcrypt('password'),
        ]);

        // Student
        User::factory()->create([
            'name' => 'Student User',
            'email' => 'student@lms.com',
            'role' => 'student',
            'password' => bcrypt('password'),
        ]);
    }
}
