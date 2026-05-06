<?php

namespace App\Livewire\Pages\Student;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.app', ['title' => 'Course Catalog'])]
class CourseCatalog extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $level = '';
    public $sort = 'latest';

    protected $queryString = [
        'search' => ['except' => ''],
        'category' => ['except' => ''],
        'level' => ['except' => ''],
        'sort' => ['except' => 'latest'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategory()
    {
        $this->resetPage();
    }

    public function updatingLevel()
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = Auth::user();
        $enrolledCourseIds = $user->enrollments()->pluck('course_id')->toArray();

        $query = Course::where('status', 'published')
            ->with(['category', 'instructor'])
            ->withCount('sections');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->category) {
            $query->whereHas('category', function ($q) {
                $q->where('slug', $this->category);
            });
        }

        if ($this->level) {
            $query->where('level', $this->level);
        }

        switch ($this->sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        return view('pages.student.course-catalog', [
            'courses' => $query->paginate(12),
            'categories' => Category::all(),
            'enrolledCourseIds' => $enrolledCourseIds,
        ]);
    }
}
