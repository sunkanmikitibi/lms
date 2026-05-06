<?php

namespace App\Livewire\Pages\Student;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.app', ['title' => 'My Learning'])]
class MyCourses extends Component
{
    public function render()
    {
        $user = Auth::user();
        
        $enrollments = $user->enrollments()
            ->with(['course.category', 'course.instructor', 'course.sections.lessons'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($enrollment) use ($user) {
                $course = $enrollment->course;
                $totalLessons = $course->sections->flatMap->lessons->count();
                $completedLessons = $user->lessonProgress()->whereIn('lesson_id', $course->sections->flatMap->lessons->pluck('id'))->where('is_completed', true)->count();
                $course->progress_percentage = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
                $course->is_completed = !is_null($enrollment->completed_at);
                return $course;
            });

        return view('pages.student.my-courses', [
            'enrollments' => $enrollments
        ]);
    }
}
