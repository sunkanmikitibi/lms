<?php

use App\Models\User;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Lesson;
use App\Models\Category;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Livewire\Pages\Learn\CoursePlayer;
use Livewire\Livewire;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->instructor = User::factory()->create(['role' => 'instructor']);
    $this->student = User::factory()->create(['role' => 'student']);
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

    $this->section = $this->course->sections()->create(['title' => 'Section 1', 'sort_order' => 1]);
    $this->lesson1 = $this->section->lessons()->create(['title' => 'Lesson 1', 'type' => 'text', 'content' => 'Content 1', 'sort_order' => 1]);
    $this->lesson2 = $this->section->lessons()->create(['title' => 'Lesson 2', 'type' => 'text', 'content' => 'Content 2', 'sort_order' => 2]);

    Enrollment::create(['user_id' => $this->student->id, 'course_id' => $this->course->id]);
    
    $this->lesson1 = Lesson::find($this->lesson1->id);
    $this->lesson2 = Lesson::find($this->lesson2->id);
});

it('redirects unenrolled students', function () {
    $stranger = User::factory()->create();
    actingAs($stranger);

    Livewire::test(CoursePlayer::class, ['course' => $this->course])
        ->assertRedirect(route('courses.show', $this->course));
});

it('loads the course player for enrolled students', function () {
    actingAs($this->student);

    Livewire::test(CoursePlayer::class, ['course' => $this->course])
        ->assertOk()
        ->assertSee($this->lesson1->title);
});

it('can navigate between lessons', function () {
    actingAs($this->student);

    Livewire::test(CoursePlayer::class, ['course' => $this->course])
        ->assertSet('currentLesson.id', (int) $this->lesson1->id)
        ->call('nextLesson')
        ->assertSet('currentLesson.id', (int) $this->lesson2->id)
        ->call('previousLesson')
        ->assertSet('currentLesson.id', (int) $this->lesson1->id);
});

it('can mark lesson as complete and advance', function () {
    actingAs($this->student);

    Livewire::test(CoursePlayer::class, ['course' => $this->course])
        ->assertSet('currentLesson.id', (int) $this->lesson1->id)
        ->call('toggleComplete')
        ->assertSet('currentLesson.id', (int) $this->lesson2->id);

    expect(LessonProgress::where('user_id', $this->student->id)->where('lesson_id', $this->lesson1->id)->where('is_completed', true)->exists())->toBeTrue();
});
