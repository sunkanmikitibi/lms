<?php

use App\Models\Course;
use App\Models\Category;
use App\Models\User;

it('renders the landing page', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('EduLearn Pro')
        ->assertSee('Explore Courses');
});

it('displays featured courses on the landing page', function () {
    $category = Category::factory()->create(['name' => 'Web Development']);
    $instructor = User::factory()->create();
    $course = Course::factory()->create([
        'title' => 'Test Course Title',
        'status' => 'published',
        'category_id' => $category->id,
        'user_id' => $instructor->id,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Test Course Title')
        ->assertSee('Web Development');
});

it('displays top categories on the landing page', function () {
    Category::factory()->create(['name' => 'Data Science']);
    
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Data Science')
        ->assertSee('Top Categories');
});
