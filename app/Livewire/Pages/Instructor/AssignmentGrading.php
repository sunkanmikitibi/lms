<?php

namespace App\Livewire\Pages\Instructor;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Notifications\AssignmentGraded;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AssignmentGrading extends Component
{
    use WithPagination;
    use AuthorizesRequests;

    public Assignment $assignment;
    public $filterStatus = 'all'; // all, pending, graded
    
    // Grading Modal State
    public $gradingSubmissionId;
    public $grade;
    public $feedback;
    public $isGradingModalOpen = false;

    public function mount(Assignment $assignment)
    {
        // Add authorization check here if needed, e.g., ensure user is instructor of the course
        // $this->authorize('update', $assignment->lesson->section->course);
        
        $this->assignment = $assignment;
    }

    public function openGradingModal($submissionId)
    {
        $submission = AssignmentSubmission::find($submissionId);
        $this->gradingSubmissionId = $submission->id;
        $this->grade = $submission->grade;
        $this->feedback = $submission->feedback;
        $this->isGradingModalOpen = true;
    }

    public function closeGradingModal()
    {
        $this->isGradingModalOpen = false;
        $this->reset(['gradingSubmissionId', 'grade', 'feedback']);
    }

    public function saveGrade()
    {
        $this->validate([
            'grade' => 'required|integer|min:0|max:' . $this->assignment->max_points,
            'feedback' => 'nullable|string|max:1000',
        ]);

        $submission = AssignmentSubmission::find($this->gradingSubmissionId);
        $submission->update([
            'grade' => $this->grade,
            'feedback' => $this->feedback,
            'status' => 'graded',
            'graded_at' => now(),
        ]);

        // Notify the student
        $submission->user->notify(new AssignmentGraded($submission));

        $this->closeGradingModal();
        $this->dispatch('notify', ['message' => 'Grade saved successfully!', 'type' => 'success']);
    }

    public function render()
    {
        $submissions = $this->assignment->submissions()
            ->with('user')
            ->when($this->filterStatus !== 'all', function ($query) {
                return $query->where('status', $this->filterStatus);
            })
            ->latest('submitted_at')
            ->paginate(10);

        return view('livewire.pages.instructor.assignment-grading', [
            'submissions' => $submissions
        ])->layout('layouts.app', ['title' => 'Grade Assignment: ' . $this->assignment->title]);
    }
}
