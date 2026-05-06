<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Models\Course;
use App\Models\CourseReview;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

class CourseReviews extends Component
{
    use WithPagination;

    public Course $course;
    public $rating = 5;
    public $comment = '';
    public $isEditing = false;
    public $userReviewId = null;

    protected $rules = [
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'required|string|min:3|max:500',
    ];

    public function mount(Course $course)
    {
        $this->course = $course;
        $this->loadUserReview();
    }

    public function loadUserReview()
    {
        if (Auth::check()) {
            $review = CourseReview::where('user_id', Auth::id())
                ->where('course_id', $this->course->id)
                ->first();

            if ($review) {
                $this->userReviewId = $review->id;
                $this->rating = $review->rating;
                $this->comment = $review->comment;
            }
        }
    }

    public function submit()
    {
        $this->validate();

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check enrollment
        if (!$this->course->students()->where('user_id', Auth::id())->exists()) {
            session()->flash('error', 'You must be enrolled to review this course.');
            return;
        }

        CourseReview::updateOrCreate(
            ['user_id' => Auth::id(), 'course_id' => $this->course->id],
            [
                'rating' => $this->rating,
                'comment' => $this->comment,
            ]
        );

        $this->isEditing = false;
        $this->loadUserReview();
        session()->flash('message', 'Review submitted successfully!');
    }

    public function edit()
    {
        $this->isEditing = true;
    }

    public function cancelEdit()
    {
        $this->isEditing = false;
        $this->loadUserReview();
    }

    public function render()
    {
        $reviews = $this->course->reviews()
            ->with('user')
            ->latest()
            ->paginate(5);

        return view('livewire.components.course-reviews', [
            'reviews' => $reviews,
            'canReview' => Auth::check() && $this->course->students()->where('user_id', Auth::id())->exists(),
            'hasReviewed' => !is_null($this->userReviewId),
        ]);
    }
}
