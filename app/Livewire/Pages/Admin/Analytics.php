<?php

namespace App\Livewire\Pages\Admin;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Platform Analytics'])]
class Analytics extends Component
{
    public function render()
    {
        $now = now();
        $startOfYear = $now->copy()->startOfYear();

        // 1. Revenue Trends (Last 6 Months)
        $revenueData = Transaction::where('status', 'successful')
            ->where('created_at', '>=', $now->copy()->subMonths(6))
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%b %Y') as month"),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('month')
            ->orderBy('created_at')
            ->get();

        // 2. Enrollment Growth (Last 6 Months)
        $enrollmentData = Enrollment::where('created_at', '>=', $now->copy()->subMonths(6))
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%b %Y') as month"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('month')
            ->orderBy('created_at')
            ->get();

        // 3. Category Distribution
        $categoryDistribution = Course::groupBy('category_id')
            ->with('category')
            ->select('category_id', DB::raw('count(*) as total'))
            ->get()
            ->map(fn($item) => [
                'name' => $item->category->name ?? 'Uncategorized',
                'count' => $item->total
            ]);

        // 4. Top Courses (by Students)
        $topCourses = Course::withCount('enrollments')
            ->with('instructor')
            ->orderBy('enrollments_count', 'desc')
            ->take(5)
            ->get();

        // 5. Hero Stats
        $totalRevenue = Transaction::where('status', 'successful')->sum('amount');
        $totalStudents = User::role('student')->count();
        $totalEnrollments = Enrollment::count();
        $avgCourseRating = DB::table('course_reviews')->avg('rating') ?: 0;

        return view('pages.admin.analytics', [
            'revenueTrends' => $revenueData,
            'enrollmentTrends' => $enrollmentData,
            'categoryDistribution' => $categoryDistribution,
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
