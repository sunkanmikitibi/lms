<?php

namespace Database\Factories;

use App\Models\CourseSection;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseSectionFactory extends Factory
{
    protected $model = CourseSection::class;

    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => $this->faker->sentence(3),
            'sort_order' => $this->faker->numberBetween(1, 100),
        ];
    }
}
