<?php

namespace App\Livewire\Pages\Instructor\Courses;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public Course $course;

    public $title;
    public $slug;
    public $description;
    public $category_id;
    public $price;
    public $level;
    public $status;
    public $thumbnail;
    public $oldThumbnail;

    protected $rules = [
        'title' => 'required|string|max:255',
        'slug' => 'required|string|max:255',
        'description' => 'nullable|string',
        'category_id' => 'required|exists:categories,id',
        'price' => 'required|numeric|min:0',
        'level' => 'required|in:beginner,intermediate,advanced',
        'status' => 'required|in:draft,published,archived',
        'thumbnail' => 'nullable|image|max:1024', // 1MB Max
    ];

    public function mount(Course $course)
    {
        // Ensure the instructor owns this course
        if ($course->user_id !== Auth::id()) {
             abort(403);
        }

        $this->course = $course;
        $this->title = $course->title;
        $this->slug = $course->slug;
        $this->description = $course->description;
        $this->category_id = $course->category_id;
        $this->price = $course->price;
        $this->level = $course->level;
        $this->status = $course->status;
        $this->oldThumbnail = $course->thumbnail;
    }

    public function updatedTitle($value)
    {
        $this->slug = \Illuminate\Support\Str::slug($value);
    }

    public function save()
    {
        $validated = $this->validate();

        if ($this->thumbnail) {
            $validated['thumbnail'] = $this->thumbnail->store('courses', 'public');
        } else {
            unset($validated['thumbnail']);
        }

        $this->course->update($validated);

        session()->flash('message', 'Course updated successfully!');
    }

    public function render()
    {
        return view('pages.instructor.courses.edit', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
