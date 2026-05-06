<?php

namespace App\Livewire\Pages\Instructor;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

#[Layout('layouts.app', ['title' => 'Instructor Dashboard'])]
class Dashboard extends Component
{
    public function render()
    {
        $instructor = Auth::user();
        $courseIds = $instructor->courses()->pluck('id');
        
        $totalStudents = Enrollment::whereIn('course_id', $courseIds)
            ->distinct('user_id')
            ->count();
            
        $activeEnrollments = Enrollment::whereIn('course_id', $courseIds)->count();
        
        $publishedCourses = $instructor->courses()->where('status', 'published')->count();
        
        $recentEnrollments = Enrollment::with(['user', 'course'])
            ->whereIn('course_id', $courseIds)
            ->latest()
            ->take(5)
            ->get();

        $totalCourses = $courseIds->count();

        // New Stats for Advanced Analytics
        // Revenue is calculated from transactions tied to their courses (metadata->course_id)
        $totalRevenue = Transaction::where('status', 'successful')
            ->whereIn('metadata->course_id', $courseIds)
            ->sum('amount');
        
        // Student Progress: Avg completion percentage
        $lessonIds = \App\Models\Lesson::whereIn('course_section_id', function($query) use ($courseIds) {
            $query->select('id')->from('course_sections')->whereIn('course_id', $courseIds);
        })->pluck('id');

        $totalLessons = $lessonIds->count();
        
        $totalCompletions = \App\Models\LessonProgress::where('is_completed', true)
            ->whereIn('lesson_id', $lessonIds)
            ->count();
            
        $completionRate = 0;
        if ($activeEnrollments > 0 && $totalLessons > 0) {
            $completionRate = ($totalCompletions / ($activeEnrollments * $totalLessons)) * 100;
        }

        // Enrollment Trends (Last 7 Days)
        $enrollmentTrends = Enrollment::whereIn('course_id', $courseIds)
            ->where('created_at', '>=', now()->subDays(7))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('pages.instructor.dashboard', [
            'totalStudents' => $totalStudents,
            'activeEnrollments' => $activeEnrollments,
            'publishedCourses' => $publishedCourses,
            'recentEnrollments' => $recentEnrollments,
            'totalCourses' => $totalCourses,
            'totalRevenue' => $totalRevenue,
            'completionRate' => round($completionRate, 1),
            'enrollmentTrends' => $enrollmentTrends,
        ]);
    }
}
