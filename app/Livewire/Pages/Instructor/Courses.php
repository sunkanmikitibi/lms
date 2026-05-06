<?php

namespace App\Livewire\Pages\Instructor;

use Livewire\Component;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class Courses extends Component
{
    public function submitForReview($courseId)
    {
        $course = Auth::user()->courses()->findOrFail($courseId);
        
        if ($course->status === Course::STATUS_DRAFT || $course->status === Course::STATUS_REJECTED) {
            $course->update(['status' => Course::STATUS_PENDING]);
            session()->flash('success', 'Course submitted for review!');
        }
    }

    public function render()
    {
        $user = Auth::user();
        $courses = $user->courses()->withCount('enrollments')->orderByDesc('created_at')->get();
        
        $stats = [
            'total_courses' => $courses->count(),
            'total_students' => Enrollment::whereIn('course_id', $courses->pluck('id'))->distinct('user_id')->count(),
            'total_revenue' => $courses->sum(function($course) {
                return $course->price * $course->enrollments_count;
            }),
        ];

        return view('pages.instructor.courses', [
            'courses' => $courses,
            'stats' => $stats,
        ]);
    }
}
