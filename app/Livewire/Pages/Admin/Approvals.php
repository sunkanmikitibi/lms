<?php

namespace App\Livewire\Pages\Admin;

use App\Models\Course;
use App\Notifications\CourseApproved;
use App\Notifications\CourseRejected;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.app', ['title' => 'Course Approvals'])]
class Approvals extends Component
{
    use WithPagination;

    public function approveCourse($courseId)
    {
        $course = Course::with('instructor')->findOrFail($courseId);
        $course->update(['status' => Course::STATUS_PUBLISHED]);
        $course->instructor->notify(new CourseApproved($course));
        session()->flash('success', "Course '{$course->title}' has been approved and published.");
    }

    public function rejectCourse($courseId)
    {
        $course = Course::with('instructor')->findOrFail($courseId);
        $course->update(['status' => Course::STATUS_REJECTED]);
        $course->instructor->notify(new CourseRejected($course));
        session()->flash('error', "Course '{$course->title}' has been rejected.");
    }

    public function render()
    {
        $pendingCourses = Course::where('status', Course::STATUS_PENDING)
            ->with('instructor')
            ->latest()
            ->paginate(10);

        return view('pages.admin.approvals', [
            'pendingCourses' => $pendingCourses
        ]);
    }
}
