<?php

namespace App\Notifications;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewMessage extends Notification
{
    use Queueable;

    public function __construct(protected Conversation $conversation, protected User $sender) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => 'New Message',
            'message' => "{$this->sender->name} sent you a message.",
            'icon' => 'chat-bubble-left-ellipsis',
            'action_url' => route('student.dashboard') . '?conversation=' . $this->conversation->id,
        ];
    }
}
