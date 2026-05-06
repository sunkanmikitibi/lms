<?php

namespace App\Livewire\Pages\Courses;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Course;
use App\Models\Enrollment;
use App\Notifications\NewEnrollment;
use Illuminate\Support\Facades\Auth;

#[Layout('components.layouts.guest')]
class Show extends Component
{
    public Course $course;

    public function mount(Course $course)
    {
        if ($course->status !== 'published' && (!Auth::check() || Auth::id() !== $course->user_id)) {
            abort(404);
        }
        
        $this->course = $course->load(['category', 'instructor', 'sections.lessons']);
    }

    public function enroll()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $this->course->id)
            ->first();

        if ($enrollment) {
            return redirect()->route('learn.course', $this->course);
        }

        Enrollment::create([
            'user_id' => Auth::id(),
            'course_id' => $this->course->id,
            'enrolled_at' => now(),
        ]);

        // Notify the instructor
        $this->course->instructor->notify(new NewEnrollment($this->course, Auth::user()));

        return redirect()->route('learn.course', $this->course);
    }

    public function messageInstructor()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $instructorId = $this->course->user_id; // Changed from instructor_id to user_id as per Course model
        $studentId = Auth::id();

        if ($instructorId === $studentId) {
            session()->flash('error', 'You cannot message yourself.');
            return;
        }

        $conversation = Conversation::firstOrCreate([
            'student_id' => $studentId,
            'instructor_id' => $instructorId
        ]);

        return redirect()->route('dashboard.messages', ['conversation' => $conversation->id]);
    }

    protected $listeners = ['review-submitted' => '$refresh'];

    public function render()
    {
        $isEnrolled = Auth::check() && Enrollment::where('user_id', Auth::id())->where('course_id', $this->course->id)->exists();
        
        $reviews = $this->course->reviews()->with('user')->latest()->get();

        return view('pages.courses.show', [
            'isEnrolled' => $isEnrolled,
            'reviews' => $reviews
        ]);
    }
}
