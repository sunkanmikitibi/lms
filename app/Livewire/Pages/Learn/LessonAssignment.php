<?php

namespace App\Livewire\Pages\Learn;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Lesson;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Auth;

class LessonAssignment extends Component
{
    use WithFileUploads;

    public Lesson $lesson;
    public $assignment;
    public $submissionFile;
    public $comments;
    public $existingSubmission;

    public function mount(Lesson $lesson)
    {
        $this->lesson = $lesson;
        $this->assignment = $lesson->assignment;
        $this->loadSubmission();
    }

    public function loadSubmission()
    {
        $this->existingSubmission = AssignmentSubmission::where('assignment_id', $this->assignment->id)
            ->where('user_id', Auth::id())
            ->first();
    }

    public function submit()
    {
        $this->validate([
            'submissionFile' => 'required|file|max:10240', // 10MB max
            'comments' => 'nullable|string|max:1000',
        ]);

        $path = $this->submissionFile->store('assignments/' . $this->assignment->id, 'public');

        AssignmentSubmission::create([
            'assignment_id' => $this->assignment->id,
            'user_id' => Auth::id(),
            'file_path' => $path,
            'comments' => $this->comments,
            'submitted_at' => now(),
            'status' => 'pending',
        ]);

        $this->loadSubmission();
        $this->dispatch('start-confetti'); 
        $this->dispatch('notify', ['message' => 'Assignment submitted successfully!', 'type' => 'success']);
        
        // Mark lesson as complete
        $this->dispatch('lesson-completed', lessonId: $this->lesson->id);
    }

    public function render()
    {
        return view('livewire.pages.learn.lesson-assignment');
    }
}
