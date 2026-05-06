<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Badge;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'name' => 'First Lesson',
                'slug' => 'first-lesson',
                'description' => 'Completed your very first lesson!',
                'icon' => 'academic-cap',
                'type' => 'automated',
                'criteria' => ['type' => 'lesson_count', 'value' => 1],
            ],
            [
                'name' => 'Fast Learner',
                'slug' => 'fast-learner',
                'description' => 'Completed 5 lessons in a single day.',
                'icon' => 'bolt',
                'type' => 'automated',
                'criteria' => ['type' => 'daily_lessons', 'value' => 5],
            ],
            [
                'name' => 'Quiz Master',
                'slug' => 'quiz-master',
                'description' => 'Scored 100% on any quiz.',
                'icon' => 'sparkles',
                'type' => 'automated',
                'criteria' => ['type' => 'perfect_quiz', 'value' => 1],
            ],
            [
                'name' => 'Course Finisher',
                'slug' => 'course-finisher',
                'description' => 'Earned your first certificate.',
                'icon' => 'trophy',
                'type' => 'automated',
                'criteria' => ['type' => 'certificate_count', 'value' => 1],
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['slug' => $badge['slug']], $badge);
        }
    }
}
