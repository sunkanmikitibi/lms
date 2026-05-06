<?php

namespace App\Livewire\Components\Learn;

use App\Models\Lesson;
use App\Models\LessonQuestion;
use App\Models\LessonAnswer;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Discussion extends Component
{
    public Lesson $lesson;
    public $content = '';
    public $answerContent = []; // Array to hold answers for each question

    public function mount(Lesson $lesson)
    {
        $this->lesson = $lesson;
    }

    protected $rules = [
        'content' => 'required|string|min:5',
    ];

    public function postQuestion()
    {
        $this->validate();

        LessonQuestion::create([
            'user_id' => Auth::id(),
            'lesson_id' => $this->lesson->id,
            'content' => $this->content,
        ]);

        $this->content = '';
        session()->flash('success', 'Question posted successfully!');
    }

    public function postAnswer($questionId)
    {
        $this->validate([
            "answerContent.{$questionId}" => 'required|string|min:2',
        ], [
            "answerContent.{$questionId}.required" => 'Answer is required.',
            "answerContent.{$questionId}.min" => 'Answer must be at least 2 characters.',
        ]);

        LessonAnswer::create([
            'user_id' => Auth::id(),
            'question_id' => $questionId,
            'content' => $this->answerContent[$questionId],
        ]);

        $this->answerContent[$questionId] = '';
    }

    public function render()
    {
        $questions = $this->lesson->questions()
            ->with(['user', 'answers.user'])
            ->latest()
            ->get();

        return view('livewire.components.learn.discussion', [
            'questions' => $questions
        ]);
    }
}
