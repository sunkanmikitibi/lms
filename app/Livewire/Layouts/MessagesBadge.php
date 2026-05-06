<?php

namespace App\Livewire\Layouts;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MessagesBadge extends Component
{
    public function getUnreadCountProperty(): int
    {
        $userId = Auth::id();

        $conversationIds = Conversation::where('student_id', $userId)
            ->orWhere('instructor_id', $userId)
            ->pluck('id');

        return Message::whereIn('conversation_id', $conversationIds)
            ->where('sender_id', '!=', $userId)
            ->where('is_read', false)
            ->count();
    }

    public function render()
    {
        return view('livewire.layouts.messages-badge');
    }
}
