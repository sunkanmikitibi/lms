<?php

namespace App\Livewire\Pages\Instructor;

use Livewire\Component;
use App\Models\Course;
use App\Models\Announcement;
use Illuminate\Support\Facades\Auth;

class Announcements extends Component
{
    public Course $course;
    public $showModal = false;
    
    // Form properties
    public $title = '';
    public $content = '';
    public $published_at = null;
    public $editingId = null;
    
    public function mount(Course $course)
    {
        // Ensure the instructor owns this course
        if ($course->user_id !== Auth::id()) {
            abort(403);
        }
        
        $this->course = $course;
    }
    
    public function create()
    {
        $this->reset(['title', 'content', 'published_at', 'editingId']);
        $this->showModal = true;
    }
    
    public function edit($announcementId)
    {
        $announcement = Announcement::findOrFail($announcementId);
        
        $this->editingId = $announcement->id;
        $this->title = $announcement->title;
        $this->content = $announcement->content;
        $this->published_at = $announcement->published_at?->format('Y-m-d\TH:i');
        $this->showModal = true;
    }
    
    public function save()
    {
        $validated = $this->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published_at' => 'nullable|date',
        ]);
        
        if ($this->editingId) {
            Announcement::find($this->editingId)->update([
                'title' => $this->title,
                'content' => $this->content,
                'published_at' => $this->published_at,
            ]);
            
            session()->flash('message', 'Announcement updated successfully!');
        } else {
            Announcement::create([
                'course_id' => $this->course->id,
                'user_id' => Auth::id(),
                'title' => $this->title,
                'content' => $this->content,
                'published_at' => $this->published_at ?? now(),
            ]);
            
            session()->flash('message', 'Announcement created successfully!');
        }
        
        $this->showModal = false;
        $this->reset(['title', 'content', 'published_at', 'editingId']);
    }
    
    public function delete($announcementId)
    {
        Announcement::findOrFail($announcementId)->delete();
        session()->flash('message', 'Announcement deleted successfully!');
    }
    
    public function render()
    {
        return view('pages.instructor.announcements', [
            'announcements' => $this->course->announcements()
                ->with('author')
                ->latest()
                ->get(),
        ]);
    }
}
