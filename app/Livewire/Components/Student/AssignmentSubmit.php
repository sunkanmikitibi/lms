<?php

namespace App\Livewire\Components\Student;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssignmentSubmit extends Component
{
    use WithFileUploads;
    
    public Lesson $lesson;
    public Assignment $assignment;
    public $file;
    public $comments = '';
    public $existingSubmission = null;
    
    public function mount(Lesson $lesson)
    {
        $this->lesson = $lesson;
        $this->assignment = $lesson->assignment;
        
        // Check for existing submission
        $this->existingSubmission = AssignmentSubmission::where('assignment_id', $this->assignment->id)
            ->where('user_id', Auth::id())
            ->first();
    }
    
    public function submit()
    {
        $this->validate([
            'file' => 'required|file|max:10240', // 10MB max
            'comments' => 'nullable|string|max:1000',
        ]);
        
        // Store the file
        $path = $this->file->store('assignments', 'public');
        
        // Create or update submission
        if ($this->existingSubmission) {
            // Delete old file
            Storage::disk('public')->delete($this->existingSubmission->file_path);
            
            $this->existingSubmission->update([
                'file_path' => $path,
                'comments' => $this->comments,
                'submitted_at' => now(),
                'status' => 'pending',
                'grade' => null,
                'feedback' => null,
            ]);
        } else {
            AssignmentSubmission::create([
                'assignment_id' => $this->assignment->id,
                'user_id' => Auth::id(),
                'file_path' => $path,
                'comments' => $this->comments,
                'submitted_at' => now(),
                'status' => 'pending',
            ]);
        }
        
        session()->flash('message', 'Assignment submitted successfully!');
        $this->reset(['file', 'comments']);
        
        // Refresh submission
        $this->existingSubmission = AssignmentSubmission::where('assignment_id', $this->assignment->id)
            ->where('user_id', Auth::id())
            ->first();
    }
    
    public function render()
    {
        return view('livewire.components.student.assignment-submit');
    }
}
