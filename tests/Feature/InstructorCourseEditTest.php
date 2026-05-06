<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class InstructorCourseEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_can_update_course_status()
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $category = Category::factory()->create();
        $course = Course::factory()->create([
            'user_id' => $instructor->id,
            'category_id' => $category->id,
            'status' => 'draft',
        ]);

        $this->actingAs($instructor);

        // Test updating status to 'published'
        Livewire::test('pages.instructor.courses.edit', ['course' => $course])
            ->set('status', 'published')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'status' => 'published',
        ]);

        // Test updating status to 'archived'
        $course->refresh();
        Livewire::test('pages.instructor.courses.edit', ['course' => $course])
            ->set('status', 'archived')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'status' => 'archived',
        ]);
    }
}
