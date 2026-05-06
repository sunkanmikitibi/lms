<?php

namespace App\Livewire\Components\Student;

use Livewire\Component;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\QuizGradingService;
use Illuminate\Support\Facades\Auth;

class QuizPlayer extends Component
{
    public Lesson $lesson;
    public Quiz $quiz;
    public $answers = [];
    public $currentAttempt = null;
    public $timeRemaining = null;
    public $quizStarted = false;
    
    protected QuizGradingService $gradingService;
    
    public function boot(QuizGradingService $gradingService)
    {
        $this->gradingService = $gradingService;
    }
    
    public function mount(Lesson $lesson)
    {
        $this->lesson = $lesson;
        $this->quiz = $lesson->quiz;
        
        // Check if user has an incomplete attempt
        $this->currentAttempt = QuizAttempt::where('quiz_id', $this->quiz->id)
            ->where('user_id', Auth::id())
            ->whereNull('completed_at')
            ->first();
        
        if ($this->currentAttempt) {
            $this->quizStarted = true;
            $this->calculateTimeRemaining();
        }
    }
    
    public function startQuiz()
    {
        if (!$this->gradingService->canRetake($this->quiz, Auth::user())) {
            session()->flash('error', 'You have reached the maximum number of attempts for this quiz.');
            return;
        }
        
        $this->currentAttempt = QuizAttempt::create([
            'quiz_id' => $this->quiz->id,
            'user_id' => Auth::id(),
            'started_at' => now(),
        ]);
        
        $this->quizStarted = true;
        $this->calculateTimeRemaining();
    }
    
    public function calculateTimeRemaining()
    {
        if ($this->quiz->time_limit && $this->currentAttempt) {
            $elapsed = now()->diffInMinutes($this->currentAttempt->started_at);
            $this->timeRemaining = max(0, $this->quiz->time_limit - $elapsed);
        }
    }
    
    public function submitQuiz()
    {
        $this->validate([
            'answers.*' => 'required|exists:quiz_options,id',
        ]);
        
        // Save answers
        foreach ($this->answers as $questionId => $optionId) {
            \App\Models\QuizAnswer::create([
                'quiz_attempt_id' => $this->currentAttempt->id,
                'quiz_question_id' => $questionId,
                'quiz_option_id' => $optionId,
            ]);
        }
        
        // Grade the attempt
        $this->gradingService->gradeAttempt($this->currentAttempt);
        
        // Redirect to results
        return redirect()->route('quiz.results', $this->currentAttempt);
    }
    
    public function render()
    {
        $questions = $this->quiz->questions()->with('options')->get();
        $previousAttempts = QuizAttempt::where('quiz_id', $this->quiz->id)
            ->where('user_id', Auth::id())
            ->whereNotNull('completed_at')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('livewire.components.student.quiz-player', [
            'questions' => $questions,
            'previousAttempts' => $previousAttempts,
            'canRetake' => $this->gradingService->canRetake($this->quiz, Auth::user()),
            'bestScore' => $this->gradingService->getBestScore($this->quiz, Auth::user()),
        ]);
    }
}
