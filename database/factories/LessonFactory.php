<?php

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\CourseSection;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        return [
            'course_section_id' => CourseSection::factory(),
            'title' => $this->faker->sentence(4),
            'content' => $this->faker->paragraph(),
            'duration' => $this->faker->numberBetween(5, 60),
            'type' => 'video',
            'is_preview' => $this->faker->boolean(20),
            'sort_order' => $this->faker->numberBetween(1, 100),
            'slug' => $this->faker->slug(),
        ];
    }
}
