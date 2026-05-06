<?php

use App\Models\User;
use App\Models\Course;
use App\Models\Category;
use App\Models\Enrollment;
use App\Livewire\Pages\Courses\Show;
use Livewire\Livewire;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->instructor = User::factory()->create(['role' => 'instructor']);
    $this->category = Category::create(['name' => 'Test', 'slug' => 'test']);
    $this->course = Course::create([
        'user_id' => $this->instructor->id,
        'category_id' => $this->category->id,
        'title' => 'Test Course',
        'slug' => 'test-course',
        'description' => 'Test Description',
        'price' => 0,
        'status' => 'published'
    ]);
});

it('unauthenticated users are redirected to login', function () {
    Livewire::test(Show::class, ['course' => $this->course])
        ->call('enroll')
        ->assertRedirect(route('login'));
});

it('authenticated users can enroll in a course', function () {
    $student = User::factory()->create(['role' => 'student']);
    
    actingAs($student);

    Livewire::test(Show::class, ['course' => $this->course])
        ->call('enroll')
        ->assertRedirect(route('learn.course', $this->course));

    expect(Enrollment::where('user_id', $student->id)->where('course_id', $this->course->id)->exists())->toBeTrue();
});

it('already enrolled users are redirected to player', function () {
    $student = User::factory()->create(['role' => 'student']);
    Enrollment::create(['user_id' => $student->id, 'course_id' => $this->course->id]);

    actingAs($student);

    Livewire::test(Show::class, ['course' => $this->course])
        ->call('enroll')
        ->assertRedirect(route('learn.course', $this->course));
});
