<?php

namespace App\Livewire\Pages\Instructor;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Instructor Analytics'])]
class Analytics extends Component
{
    public function render()
    {
        $userId = Auth::id();
        $now = now();

        $instructorCourseIds = Course::where('user_id', $userId)->pluck('id');

        $revenueData = Transaction::where('status', 'successful')
            ->whereIn('metadata->course_id', $instructorCourseIds)
            ->where('created_at', '>=', $now->copy()->subMonths(6))
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%b %Y') as month"),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('month')
            ->orderBy('created_at')
            ->get();

        // 2. Enrollment Growth (Last 6 Months)
        $enrollmentData = Enrollment::whereIn('course_id', $instructorCourseIds)
            ->where('created_at', '>=', $now->copy()->subMonths(6))
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%b %Y') as month"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('month')
            ->orderBy('created_at')
            ->get();

        // 3. Top Courses (by Students)
        $topCourses = Course::where('user_id', $userId)
            ->withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->take(5)
            ->get();

        // 4. Hero Stats
        $totalRevenue = Transaction::where('status', 'successful')
            ->whereIn('metadata->course_id', $instructorCourseIds)
            ->sum('amount');
            
        $totalStudents = Enrollment::whereIn('course_id', $instructorCourseIds)
            ->distinct('user_id')
            ->count('user_id');
            
        $totalEnrollments = Enrollment::whereIn('course_id', $instructorCourseIds)->count();
        
        $avgCourseRating = DB::table('course_reviews')
            ->whereIn('course_id', $instructorCourseIds)
            ->avg('rating') ?: 0;

        return view('pages.instructor.analytics', [
            'revenueTrends' => $revenueData,
            'enrollmentTrends' => $enrollmentData,
            'topCourses' => $topCourses,
            'stats' => [
                'total_revenue' => $totalRevenue,
                'total_students' => $totalStudents,
                'total_enrollments' => $totalEnrollments,
                'avg_rating' => round($avgCourseRating, 1)
            ]
        ]);
    }
}
