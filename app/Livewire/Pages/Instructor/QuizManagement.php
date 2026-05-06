<?php

namespace App\Livewire\Pages\Instructor;

use Livewire\Component;
use App\Models\Lesson;

class QuizManagement extends Component
{
    public Lesson $lesson;
    
    public function mount(Lesson $lesson)
    {
        // Ensure the instructor owns this lesson's course
        if ($lesson->section->course->user_id !== auth()->id()) {
            abort(403);
        }
        
        $this->lesson = $lesson;
    }
    
    public function render()
    {
        return view('pages.instructor.quiz-management');
    }
}
