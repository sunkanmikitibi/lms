<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class InstructorCourseThumbnailTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_can_upload_course_thumbnail()
    {
        Storage::fake('public');

        $instructor = User::factory()->create(['role' => 'instructor']);
        $category = Category::factory()->create();
        $course = Course::factory()->create([
            'user_id' => $instructor->id,
            'category_id' => $category->id,
        ]);

        $this->actingAs($instructor);

        $file = UploadedFile::fake()->image('course.jpg');

        Livewire::test('pages.instructor.courses.edit', ['course' => $course])
            ->set('thumbnail', $file)
            ->call('save')
            ->assertHasNoErrors();

        $course->refresh();

        $this->assertNotNull($course->thumbnail);
        Storage::disk('public')->assertExists($course->thumbnail);
    }

    public function test_thumbnail_validation()
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $course = Course::factory()->create(['user_id' => $instructor->id]);

        $this->actingAs($instructor);

        // Test non-image
        Livewire::test('pages.instructor.courses.edit', ['course' => $course])
            ->set('thumbnail', UploadedFile::fake()->create('document.pdf'))
            ->call('save')
            ->assertHasErrors(['thumbnail']);

        // Test size limit (max 1MB)
        Livewire::test('pages.instructor.courses.edit', ['course' => $course])
            ->set('thumbnail', UploadedFile::fake()->image('large.jpg')->size(2000))
            ->call('save')
            ->assertHasErrors(['thumbnail']);
    }
}
