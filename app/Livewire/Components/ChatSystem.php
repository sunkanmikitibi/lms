<?php

namespace App\Livewire\Components;

use App\Models\Conversation;
use App\Models\Message;
use App\Notifications\NewMessage;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ChatSystem extends Component
{
    public $activeConversationId;

    public $newMessage = '';

    // Polling interval for real-time updates
    protected $listeners = ['refreshComponent' => '$refresh'];

    protected $queryString = ['activeConversationId' => ['except' => null, 'as' => 'conversation']];

    public function mount()
    {
        if ($this->activeConversationId) {
            $this->selectConversation($this->activeConversationId);
        } else {
            $latestConversation = $this->getConversations()->first();
            if ($latestConversation) {
                $this->selectConversation($latestConversation->id);
            }
        }
    }

    public function getConversations()
    {
        $user = Auth::user();

        return Conversation::where('student_id', $user->id)
            ->orWhere('instructor_id', $user->id)
            ->with(['student', 'instructor', 'latestMessage'])
            ->orderByDesc('updated_at')
            ->get();
    }

    public function selectConversation($conversationId)
    {
        $this->activeConversationId = $conversationId;
        $this->markAsRead();
    }

    public function markAsRead()
    {
        if ($this->activeConversationId) {
            Message::where('conversation_id', $this->activeConversationId)
                ->where('sender_id', '!=', Auth::id())
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }
    }

    public function sendMessage()
    {
        $this->validate([
            'newMessage' => 'required|string|max:1000',
        ]);

        if (! $this->activeConversationId) {
            return;
        }

        $message = Message::create([
            'conversation_id' => $this->activeConversationId,
            'sender_id' => Auth::id(),
            'body' => $this->newMessage,
        ]);

        $conversation = Conversation::find($this->activeConversationId);
        $conversation->touch();

        // Notify the other participant
        $recipient = $conversation->student_id === Auth::id()
            ? $conversation->instructor
            : $conversation->student;
        $recipient->notify(new NewMessage($conversation, Auth::user()));

        $this->newMessage = '';
    }

    public function render()
    {
        $activeConversation = null;
        $messages = [];

        if ($this->activeConversationId) {
            $activeConversation = Conversation::with(['student', 'instructor'])->find($this->activeConversationId);
            $messages = Message::where('conversation_id', $this->activeConversationId)
                ->with('sender')
                ->orderBy('created_at', 'asc')
                ->get();
        }

        return view('livewire.components.chat-system', [
            'conversations' => $this->getConversations(),
            'activeConversation' => $activeConversation,
            'messages' => $messages,
        ]);
    }
}
