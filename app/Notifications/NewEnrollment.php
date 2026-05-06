<?php

namespace App\Notifications;

use App\Models\Course;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewEnrollment extends Notification
{
    use Queueable;

    public function __construct(protected Course $course, protected User $student) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => 'New Student Enrolled',
            'message' => "{$this->student->name} enrolled in \"{$this->course->title}\".",
            'icon' => 'user-plus',
            'action_url' => route('instructor.courses'),
        ];
    }
}
