<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Models\DiscussionPost;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class CourseDiscussion extends Component
{
    public Course $course;
    public string $newPostTitle = '';
    public string $newPostBody = '';
    public string $replyBody = '';
    public ?int $replyingTo = null;
    public bool $showNewPostForm = false;

    public function toggleNewPostForm()
    {
        $this->showNewPostForm = !$this->showNewPostForm;
        $this->reset(['newPostTitle', 'newPostBody']);
    }

    public function createPost()
    {
        $this->validate([
            'newPostTitle' => 'required|string|max:255',
            'newPostBody' => 'required|string|max:5000',
        ]);

        DiscussionPost::create([
            'course_id' => $this->course->id,
            'user_id' => Auth::id(),
            'title' => $this->newPostTitle,
            'body' => $this->newPostBody,
        ]);

        $this->reset(['newPostTitle', 'newPostBody', 'showNewPostForm']);
        session()->flash('discussion_success', 'Question posted!');
    }

    public function startReply($postId)
    {
        $this->replyingTo = $postId;
        $this->replyBody = '';
    }

    public function cancelReply()
    {
        $this->replyingTo = null;
        $this->replyBody = '';
    }

    public function submitReply()
    {
        $this->validate([
            'replyBody' => 'required|string|max:5000',
        ]);

        DiscussionPost::create([
            'course_id' => $this->course->id,
            'user_id' => Auth::id(),
            'parent_id' => $this->replyingTo,
            'body' => $this->replyBody,
        ]);

        $this->reset(['replyingTo', 'replyBody']);
    }

    public function markAsSolution($replyId)
    {
        $reply = DiscussionPost::findOrFail($replyId);
        $parentPost = $reply->parent;

        // Only course instructor can mark solutions
        if ($this->course->user_id !== Auth::id()) {
            return;
        }

        // Unmark any existing solution for this thread
        DiscussionPost::where('parent_id', $parentPost->id)
            ->update(['is_solution' => false]);

        $reply->update(['is_solution' => true]);
    }

    public function render()
    {
        $posts = DiscussionPost::where('course_id', $this->course->id)
            ->whereNull('parent_id')
            ->with(['user', 'replies.user'])
            ->withCount('replies')
            ->latest()
            ->get();

        return view('livewire.components.course-discussion', [
            'posts' => $posts,
        ]);
    }
}
