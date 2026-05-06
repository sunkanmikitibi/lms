<?php

namespace App\Livewire\Components\Instructor;

use Livewire\Component;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizOption;
use App\Models\Lesson;

class QuizBuilder extends Component
{
    public $lesson;
    public $quiz;
    public $showModal = false;
    
    // Quiz properties
    public $title = '';
    public $description = '';
    public $time_limit = null;
    public $passing_score = 80;
    public $max_attempts = null;
    
    // Question management
    public $questions = [];
    public $editingQuestionIndex = null;
    
    public function mount(Lesson $lesson)
    {
        $this->lesson = $lesson;
        $this->quiz = $lesson->quiz;
        
        if ($this->quiz) {
            $this->title = $this->quiz->title;
            $this->description = $this->quiz->description;
            $this->time_limit = $this->quiz->time_limit;
            $this->passing_score = $this->quiz->passing_score;
            $this->max_attempts = $this->quiz->max_attempts;
            
            $this->loadQuestions();
        }
    }
    
    public function loadQuestions()
    {
        $this->questions = $this->quiz->questions()->with('options')->get()->map(function ($question) {
            return [
                'id' => $question->id,
                'question_text' => $question->question_text,
                'type' => $question->type,
                'points' => $question->points,
                'options' => $question->options->map(function ($option) {
                    return [
                        'id' => $option->id,
                        'option_text' => $option->option_text,
                        'is_correct' => $option->is_correct,
                    ];
                })->toArray(),
            ];
        })->toArray();
    }
    
    public function saveQuiz()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'time_limit' => 'nullable|integer|min:1',
            'passing_score' => 'required|integer|min:0|max:100',
            'max_attempts' => 'nullable|integer|min:1',
        ]);
        
        if ($this->quiz) {
            $this->quiz->update([
                'title' => $this->title,
                'description' => $this->description,
                'time_limit' => $this->time_limit,
                'passing_score' => $this->passing_score,
                'max_attempts' => $this->max_attempts,
            ]);
        } else {
            $this->quiz = Quiz::create([
                'lesson_id' => $this->lesson->id,
                'title' => $this->title,
                'description' => $this->description,
                'time_limit' => $this->time_limit,
                'passing_score' => $this->passing_score,
                'max_attempts' => $this->max_attempts,
            ]);
        }
        
        session()->flash('message', 'Quiz settings saved successfully!');
    }
    
    public function addQuestion()
    {
        $this->questions[] = [
            'id' => null,
            'question_text' => '',
            'type' => 'multiple_choice',
            'points' => 1,
            'options' => [
                ['id' => null, 'option_text' => '', 'is_correct' => false],
                ['id' => null, 'option_text' => '', 'is_correct' => false],
            ],
        ];
        
        $this->editingQuestionIndex = count($this->questions) - 1;
    }
    
    public function addOption($questionIndex)
    {
        $this->questions[$questionIndex]['options'][] = [
            'id' => null,
            'option_text' => '',
            'is_correct' => false,
        ];
    }
    
    public function removeOption($questionIndex, $optionIndex)
    {
        unset($this->questions[$questionIndex]['options'][$optionIndex]);
        $this->questions[$questionIndex]['options'] = array_values($this->questions[$questionIndex]['options']);
    }
    
    public function saveQuestion($questionIndex)
    {
        if (!$this->quiz) {
            $this->saveQuiz();
        }
        
        $questionData = $this->questions[$questionIndex];
        
        if ($questionData['id']) {
            $question = QuizQuestion::find($questionData['id']);
            $question->update([
                'question_text' => $questionData['question_text'],
                'type' => $questionData['type'],
                'points' => $questionData['points'],
            ]);
        } else {
            $question = QuizQuestion::create([
                'quiz_id' => $this->quiz->id,
                'question_text' => $questionData['question_text'],
                'type' => $questionData['type'],
                'points' => $questionData['points'],
                'order' => $questionIndex,
            ]);
            
            $this->questions[$questionIndex]['id'] = $question->id;
        }
        
        // Save options
        foreach ($questionData['options'] as $optionData) {
            if ($optionData['id']) {
                QuizOption::find($optionData['id'])->update([
                    'option_text' => $optionData['option_text'],
                    'is_correct' => $optionData['is_correct'],
                ]);
            } else {
                QuizOption::create([
                    'quiz_question_id' => $question->id,
                    'option_text' => $optionData['option_text'],
                    'is_correct' => $optionData['is_correct'],
                ]);
            }
        }
        
        $this->editingQuestionIndex = null;
        session()->flash('message', 'Question saved successfully!');
    }
    
    public function deleteQuestion($questionIndex)
    {
        if ($this->questions[$questionIndex]['id']) {
            QuizQuestion::find($this->questions[$questionIndex]['id'])->delete();
        }
        
        unset($this->questions[$questionIndex]);
        $this->questions = array_values($this->questions);
    }
    
    public function render()
    {
        return view('livewire.components.instructor.quiz-builder');
    }
}
