<?php

namespace App\Livewire\Components\Student;

use Livewire\Component;
use App\Models\QuizAttempt;
use App\Services\QuizGradingService;
use Illuminate\Support\Facades\Auth;

class QuizResults extends Component
{
    public QuizAttempt $attempt;
    public $canRetake = false;
    
    protected QuizGradingService $gradingService;
    
    public function boot(QuizGradingService $gradingService)
    {
        $this->gradingService = $gradingService;
    }
    
    public function mount(QuizAttempt $attempt)
    {
        // Ensure user owns this attempt
        if ($attempt->user_id !== Auth::id()) {
            abort(403);
        }
        
        $this->attempt = $attempt;
        $this->canRetake = $this->gradingService->canRetake($attempt->quiz, Auth::user());
    }
    
    public function retakeQuiz()
    {
        return redirect()->route('learn.course', [
            'course' => $this->attempt->quiz->lesson->section->course,
            'lesson' => $this->attempt->quiz->lesson,
        ]);
    }
    
    public function render()
    {
        $this->attempt->load(['quiz.questions.options', 'answers.question', 'answers.option']);
        
        return view('livewire.components.student.quiz-results');
    }
}
