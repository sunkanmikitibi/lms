<?php

namespace App\Livewire\Pages\Student;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.app', ['title' => 'Dashboard'])]
class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        
        $activeCourses = $user->enrollments()
            ->with(['course.category', 'course.sections.lessons'])
            ->whereNull('completed_at')
            ->take(2)
            ->get()
            ->map(function ($enrollment) use ($user) {
                $course = $enrollment->course;
                $totalLessons = $course->sections->flatMap->lessons->count();
                $completedLessons = $user->lessonProgress()->whereIn('lesson_id', $course->sections->flatMap->lessons->pluck('id'))->where('is_completed', true)->count();
                $course->progress_percentage = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
                return $course;
            });

        $stats = [
            'active_courses' => $user->enrollments()->whereNull('completed_at')->count(),
            'completed_courses' => $user->enrollments()->whereNotNull('completed_at')->count(),
            'total_points' => $user->points,
            'study_hours' => 48.5, // Placeholder for analytics
        ];

        return view('pages.student.dashboard', [
            'activeCourses' => $activeCourses,
            'stats' => $stats,
            'user' => $user,
            'currentSubscription' => $user->currentSubscription()->with('plan')->first(),
            'certificates' => $user->certificates()->with('course')->latest()->take(3)->get(),
            'quizResults' => $user->quizResults()->with('quiz.lesson')->latest()->take(5)->get(),
            'recentBadges' => $user->badges()->latest()->take(4)->get()
        ]);
    }
}
