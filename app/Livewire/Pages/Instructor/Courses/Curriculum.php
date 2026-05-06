<?php

namespace App\Livewire\Pages\Instructor\Courses;

use App\Models\Course;
use App\Models\CourseSection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Course Curriculum'])]
class Curriculum extends Component
{
    public Course $course;

    public $sections = [];

    // Section form
    public $showSectionForm = false;

    public $editingSectionId = null;

    public $sectionTitle = '';

    // Lesson form
    public $showLessonForm = false;

    public $editingLessonId = null;

    public $selectedSectionId = null;

    public $lessonTitle = '';

    public $lessonType = 'video';

    public $lessonContent = '';

    public $lessonDuration = 0;

    public $lessonIsPreview = false;

    public function mount(Course $course)
    {
        // Ensure the instructor owns this course
        // if ($course->user_id !== Auth::id()) {
        //   abort(403);
        //  }

        $this->course = $course;
        $this->loadSections();
    }

    public function loadSections()
    {
        $this->sections = $this->course->sections()
            ->with('lessons')
            ->orderBy('sort_order')
            ->get();
    }

    // Section Management
    public function addSection()
    {
        $this->reset(['sectionTitle', 'editingSectionId']);
        $this->showSectionForm = true;
    }

    public function editSection($sectionId)
    {
        $section = CourseSection::findOrFail($sectionId);
        $this->editingSectionId = $section->id;
        $this->sectionTitle = $section->title;
        $this->showSectionForm = true;
    }

    public function saveSection()
    {
        $this->validate([
            'sectionTitle' => 'required|string|max:255',
        ]);

        if ($this->editingSectionId) {
            $section = CourseSection::findOrFail($this->editingSectionId);
            $section->update(['title' => $this->sectionTitle]);
        } else {
            $maxOrder = $this->course->sections()->max('sort_order') ?? 0;
            $this->course->sections()->create([
                'title' => $this->sectionTitle,
                'sort_order' => $maxOrder + 1,
            ]);
        }

        $this->reset(['sectionTitle', 'editingSectionId', 'showSectionForm']);
        $this->loadSections();
    }

    public function deleteSection($sectionId)
    {
        $section = CourseSection::findOrFail($sectionId);
        $section->delete();
        $this->loadSections();
    }

    public function moveSectionUp($sectionId)
    {
        $section = CourseSection::findOrFail($sectionId);
        $previousSection = $this->course->sections()
            ->where('sort_order', '<', $section->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($previousSection) {
            $temp = $section->sort_order;
            $section->sort_order = $previousSection->sort_order;
            $previousSection->sort_order = $temp;
            $section->save();
            $previousSection->save();
            $this->loadSections();
        }
    }

    public function moveSectionDown($sectionId)
    {
        $section = CourseSection::findOrFail($sectionId);
        $nextSection = $this->course->sections()
            ->where('sort_order', '>', $section->sort_order)
            ->orderBy('sort_order', 'asc')
            ->first();

        if ($nextSection) {
            $temp = $section->sort_order;
            $section->sort_order = $nextSection->sort_order;
            $nextSection->sort_order = $temp;
            $section->save();
            $nextSection->save();
            $this->loadSections();
        }
    }

    // Lesson Management
    public function addLesson($sectionId)
    {
        $this->reset(['lessonTitle', 'lessonType', 'lessonContent', 'lessonDuration', 'lessonIsPreview', 'editingLessonId']);
        $this->selectedSectionId = $sectionId;
        $this->showLessonForm = true;
    }

    public function editLesson($lessonId)
    {
        $lesson = \App\Models\Lesson::findOrFail($lessonId);
        $this->editingLessonId = $lesson->id;
        $this->selectedSectionId = $lesson->course_section_id;
        $this->lessonTitle = $lesson->title;
        $this->lessonType = $lesson->type;
        $this->lessonContent = $lesson->content ?? '';
        $this->lessonDuration = $lesson->duration ?? 0;
        $this->lessonIsPreview = $lesson->is_preview;
        $this->showLessonForm = true;
    }

    public function saveLesson()
    {
        $this->validate([
            'lessonTitle' => 'required|string|max:255',
            'lessonType' => 'required|in:video,text,file,quiz',
            'lessonContent' => 'nullable|string',
            'lessonDuration' => 'nullable|integer|min:0',
        ]);

        if ($this->editingLessonId) {
            $lesson = \App\Models\Lesson::findOrFail($this->editingLessonId);
            $lesson->update([
                'title' => $this->lessonTitle,
                'type' => $this->lessonType,
                'content' => $this->lessonContent,
                'duration' => $this->lessonDuration,
                'is_preview' => $this->lessonIsPreview,
            ]);
        } else {
            $section = CourseSection::findOrFail($this->selectedSectionId);
            $maxOrder = $section->lessons()->max('sort_order') ?? 0;
            $section->lessons()->create([
                'title' => $this->lessonTitle,
                'type' => $this->lessonType,
                'content' => $this->lessonContent,
                'duration' => $this->lessonDuration,
                'is_preview' => $this->lessonIsPreview,
                'sort_order' => $maxOrder + 1,
            ]);
        }

        $this->reset(['lessonTitle', 'lessonType', 'lessonContent', 'lessonDuration', 'lessonIsPreview', 'editingLessonId', 'selectedSectionId', 'showLessonForm']);
        $this->loadSections();
    }

    public function deleteLesson($lessonId)
    {
        $lesson = \App\Models\Lesson::findOrFail($lessonId);
        $lesson->delete();
        $this->loadSections();
    }

    public function render()
    {
        return view('pages.instructor.courses.curriculum');
    }
}
