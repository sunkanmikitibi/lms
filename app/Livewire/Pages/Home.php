<?php

namespace App\Livewire\Pages;

use App\Models\Course;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest')]
class Home extends Component
{
    public function render(): \Illuminate\View\View
    {
        $courses = Course::where('status', 'published')
            ->with(['category', 'instructor'])
            ->withCount('sections')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $categories = \App\Models\Category::withCount('courses')->get();

        return view('pages.home', [
            'courses' => $courses,
            'categories' => $categories,
        ]);
    }
}
