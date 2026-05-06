<?php

namespace App\Livewire\Pages\Courses;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Course;
use App\Models\Category;

#[Layout('components.layouts.guest')]
class Browse extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryId = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $courses = Course::where('status', 'published')
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->when($this->categoryId, function ($query) {
                $query->where('category_id', $this->categoryId);
            })
            ->with(['category', 'instructor'])
            ->withCount('sections')
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        return view('pages.courses.browse', [
            'courses' => $courses,
            'categories' => Category::all()
        ]);
    }
}
