<?php

use App\Models\Course;
use App\Models\Category;
use App\Models\User;
use Livewire\Livewire;
use App\Livewire\Pages\Courses\Index;

it('renders the courses index page', function () {
    $this->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Browse Courses');
});

it('filters courses by category', function () {
    $cat1 = Category::factory()->create(['name' => 'Design', 'slug' => 'design']);
    $cat2 = Category::factory()->create(['name' => 'Coding', 'slug' => 'coding']);
    
    $instructor = User::factory()->create();
    
    Course::factory()->create([
        'title' => 'Design Course',
        'status' => 'published',
        'category_id' => $cat1->id,
        'user_id' => $instructor->id,
    ]);
    
    Course::factory()->create([
        'title' => 'Coding Course',
        'status' => 'published',
        'category_id' => $cat2->id,
        'user_id' => $instructor->id,
    ]);

    Livewire::test(Index::class)
        ->set('category', 'design')
        ->assertSee('Design Course')
        ->assertDontSee('Coding Course');
});

it('searches courses by title', function () {
    $instructor = User::factory()->create();
    Course::factory()->create(['title' => 'Unique Course Name', 'status' => 'published', 'user_id' => $instructor->id]);
    Course::factory()->create(['title' => 'Another One', 'status' => 'published', 'user_id' => $instructor->id]);

    Livewire::test(Index::class)
        ->set('search', 'Unique')
        ->assertSee('Unique Course Name')
        ->assertDontSee('Another One');
});
