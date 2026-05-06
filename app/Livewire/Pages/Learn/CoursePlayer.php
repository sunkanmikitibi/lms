<?php

namespace App\Livewire\Pages\Learn;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.app', ['title' => 'Learning'])]
class CoursePlayer extends Component
{
    public Course $course;
    public Enrollment $enrollment;
    public ?Lesson $currentLesson = null;
    public $completedLessons = [];
    
    // Quiz state
    public $quiz = null;
    public $quizAnswers = [];
    public $quizResults = null;
    public $currentQuestionIndex = 0;
    public $showQuizResults = false;

    // Notes state
    public $userNote = '';
    public $isSavingNote = false;

    // UI state
    public $activeTab = 'content'; // content, notes, resources
    public $showSidebar = false;

    public function mount(Course $course, Lesson $lesson = null)
    {
        // Ensure user is enrolled
        $enrollment = Enrollment::where('user_id', Auth::id())->where('course_id', $course->id)->first();
        
        if (!$enrollment) {
            return redirect()->route('courses.show', $course);
        }

        $this->enrollment = $enrollment;

        $this->course = $course->load(['sections.lessons' => function($query) {
            $query->orderBy('sort_order');
        }, 'sections.lessons.section.course', 'sections.lessons.quiz.questions.options', 'sections.lessons.attachments', 'sections.lessons.assignment']);
        
        if ($lesson && $lesson->exists) {
            $this->selectLesson($lesson);
        } else {
            // Pick first lesson
            $firstLesson = $this->course->sections->first()?->lessons->first();
            if ($firstLesson) {
                $this->selectLesson($firstLesson);
            }
        }

        $this->loadProgress();
    }

    public function loadProgress()
    {
        $this->completedLessons = LessonProgress::where('user_id', Auth::id())
            ->where('is_completed', true)
            ->whereIn('lesson_id', $this->course->sections->pluck('lessons')->flatten()->pluck('id'))
            ->pluck('lesson_id')
            ->toArray();
    }

    public function selectLesson(Lesson $lesson)
    {
        $this->currentLesson = $lesson;
        $this->resetQuiz();
        $this->loadNote();
        $this->activeTab = 'content';
        $this->showSidebar = false;
    }

    public function toggleSidebar()
    {
        $this->showSidebar = !$this->showSidebar;
    }

    public function loadNote()
    {
        if (!$this->currentLesson) return;
        
        $note = \App\Models\StudentNote::where('user_id', Auth::id())
            ->where('lesson_id', $this->currentLesson->id)
            ->first();
            
        $this->userNote = $note ? $note->content : '';
    }

    public function saveNote()
    {
        if (!$this->currentLesson) return;

        \App\Models\StudentNote::updateOrCreate(
            ['user_id' => Auth::id(), 'lesson_id' => $this->currentLesson->id],
            ['content' => $this->userNote]
        );

        $this->dispatch('notify', ['message' => 'Note saved successfully!', 'type' => 'success']);
    }

    public function resetQuiz()
    {
        $this->quiz = $this->currentLesson?->quiz;
        $this->quizAnswers = [];
        $this->quizResults = null;
        $this->currentQuestionIndex = 0;
        $this->showQuizResults = false;
    }

    public function submitQuiz()
    {
        if (!$this->quiz) return;

        $totalQuestions = $this->quiz->questions->count();
        $correctAnswers = 0;
        $results = [];

        foreach ($this->quiz->questions as $index => $question) {
            $submittedOptionId = $this->quizAnswers[$question->id] ?? null;
            $correctOption = $question->options->where('is_correct', true)->first();
            
            $isCorrect = $submittedOptionId == $correctOption?->id;
            if ($isCorrect) $correctAnswers++;

            $results[] = [
                'question' => $question->question_text,
                'is_correct' => $isCorrect,
                'correct_answer' => $correctOption?->option_text,
                'your_answer' => $question->options->find($submittedOptionId)?->option_text ?? 'No answer',
            ];
        }

        $score = ($correctAnswers / max(1, $totalQuestions)) * 100;
        $passed = $score >= $this->quiz->passing_score;

        $this->quizResults = [
            'score' => round($score),
            'correct_count' => $correctAnswers,
            'total_count' => $totalQuestions,
            'passed' => $passed,
            'details' => $results
        ];

        // SAVE QUIZ RESULT
        $alreadyPassed = \App\Models\QuizResult::where('user_id', Auth::id())
            ->where('quiz_id', $this->quiz->id)
            ->where('passed', true)
            ->exists();

        \App\Models\QuizResult::create([
            'user_id' => Auth::id(),
            'quiz_id' => $this->quiz->id,
            'score' => $score,
            'total_questions' => $totalQuestions,
            'correct_answers' => $correctAnswers,
            'passed' => $passed,
            'details' => $results
        ]);

        $this->showQuizResults = true;

        if ($passed) {
            if (!$alreadyPassed) {
                Auth::user()->increment('points', 50);
                Auth::user()->notify(new \App\Notifications\AchievementEarned(
                    'Quiz Master!',
                    "You've earned 50 points for passing the quiz in {$this->currentLesson->title}",
                    'sparkles'
                ));
            }
            $this->toggleComplete();
        }
    }

    public function nextLesson()
    {
        if ($next = $this->currentLesson->nextLesson()) {
            $this->selectLesson($next);
        }
    }

    public function previousLesson()
    {
        if ($previous = $this->currentLesson->previousLesson()) {
            $this->selectLesson($previous);
        }
    }

    public function toggleComplete()
    {
        if (!$this->currentLesson) return;

        $alreadyCompleted = LessonProgress::where('user_id', Auth::id())
            ->where('lesson_id', $this->currentLesson->id)
            ->where('is_completed', true)
            ->exists();

        $progress = LessonProgress::updateOrCreate(
            ['user_id' => Auth::id(), 'lesson_id' => $this->currentLesson->id],
            ['is_completed' => true, 'completed_at' => now()]
        );

        if (!$alreadyCompleted) {
            Auth::user()->increment('points', 10);
            Auth::user()->notify(new \App\Notifications\AchievementEarned(
                'Lesson Complete!',
                "You earned 10 points for completing {$this->currentLesson->title}",
                'academic-cap'
            ));
        }

        $this->loadProgress();
        
        // If course completed, mark enrollment as completed
        $totalLessons = $this->course->sections->sum(fn($s) => $s->lessons->count());
        if (count($this->completedLessons) >= $totalLessons) {
            $enrollment = Enrollment::where('user_id', Auth::id())->where('course_id', $this->course->id)->first();
            if ($enrollment && !$enrollment->completed_at) {
                $enrollment->update(['completed_at' => now()]);
                $this->enrollment->refresh(); // Refresh stored enrollment
                
                // ISSUE CERTIFICATE
                app(\App\Services\CertificateService::class)->issue(Auth::user(), $this->course);

                $this->dispatch('notify', ['message' => 'Congratulations! You have earned a certificate for completing this course!', 'type' => 'success']);
            }
        }

        // Navigate to next lesson automatically if available
        $this->nextLesson();
    }

    public function render()
    {
        return view('pages.learn.course-player');
    }
    public function messageInstructor()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $instructorId = $this->course->user_id;
        $studentId = Auth::id();

        if ($instructorId === $studentId) {
            session()->flash('error', 'You cannot message yourself.');
            return;
        }

        $conversation = Conversation::firstOrCreate([
            'student_id' => $studentId,
            'instructor_id' => $instructorId
        ]);

        return redirect()->route('messages', ['conversation' => $conversation->id]);
    }
}
