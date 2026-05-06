<?php

namespace App\Notifications;

use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseRejected extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Course $course) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => 'Course Needs Revision',
            'message' => "Your course \"{$this->course->title}\" was not approved. Please review and resubmit.",
            'icon' => 'x-circle',
            'action_url' => route('instructor.courses.edit', $this->course),
        ];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Course Review Update')
            ->greeting("Hi {$notifiable->name},")
            ->line("Your course **\"{$this->course->title}\"** was reviewed but requires some changes before it can be published.")
            ->line('Please review the feedback and make the necessary updates.')
            ->action('Edit Your Course', route('instructor.courses.edit', $this->course))
            ->line('We look forward to your updated submission!');
    }
}
