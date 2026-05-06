<?php

namespace App\Livewire\Components\Course;

use App\Models\Course;
use App\Models\CourseReview;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ReviewForm extends Component
{
    public Course $course;
    public $rating = 5;
    public $comment = '';
    public $hasReviewed = false;

    public function mount(Course $course)
    {
        $this->course = $course;
        $this->hasReviewed = CourseReview::where('user_id', Auth::id())
            ->where('course_id', $this->course->id)
            ->exists();
    }

    protected $rules = [
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'required|string|min:10',
    ];

    public function submit()
    {
        if (!Auth::check() || !Auth::user()->enrollments()->where('course_id', $this->course->id)->exists()) {
            return;
        }

        if ($this->hasReviewed) {
            return;
        }

        $this->validate();

        CourseReview::create([
            'user_id' => Auth::id(),
            'course_id' => $this->course->id,
            'rating' => $this->rating,
            'comment' => $this->comment,
        ]);

        $this->hasReviewed = true;
        $this->reset(['comment']);
        session()->flash('message', 'Thank you for your review!');
        
        $this->dispatch('review-submitted');
    }

    public function render()
    {
        return view('livewire.components.course.review-form');
    }
}
