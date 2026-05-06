<?php

namespace App\Livewire\Pages\Instructor\Courses;

use Livewire\Component;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    public $title = '';
    public $slug = '';
    public $description = '';
    public $category_id = '';
    public $price = 0;
    public $level = 'beginner';

    public function updatedTitle($value)
    {
        $this->slug = \Illuminate\Support\Str::slug($value);
    }

    protected $rules = [
        'title' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:courses,slug',
        'description' => 'nullable|string',
        'category_id' => 'nullable|exists:categories,id',
        'price' => 'required|numeric|min:0',
        'level' => 'required|in:beginner,intermediate,advanced',
    ];

    public function save()
    {
        $validated = $this->validate();

        $course = Auth::user()->courses()->create([
            'title' => $this->title,
            'slug' => $this->slug,
            'category_id' => $this->category_id ?: null,
            'description' => $this->description,
            'price' => $this->price,
            'level' => $this->level,
            'status' => 'draft',
        ]);

        session()->flash('message', 'Course created successfully!');

        return redirect()->route('instructor.courses.edit', $course);
    }

    public function render()
    {
        return view('pages.instructor.courses.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
