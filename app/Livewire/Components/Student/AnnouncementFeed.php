<?php

namespace App\Livewire\Components\Student;

use Livewire\Component;
use App\Models\Course;

class AnnouncementFeed extends Component
{
    public Course $course;
    public $limit = 5;
    
    public function mount(Course $course)
    {
        $this->course = $course;
    }
    
    public function render()
    {
        return view('livewire.components.student.announcement-feed', [
            'announcements' => $this->course->announcements()
                ->with('author')
                ->published()
                ->latest('published_at')
                ->limit($this->limit)
                ->get(),
        ]);
    }
}
