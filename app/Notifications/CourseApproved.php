<?php

namespace App\Notifications;

use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseApproved extends Notification implements ShouldQueue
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
            'title' => 'Course Approved! 🎉',
            'message' => "Your course \"{$this->course->title}\" has been approved and is now live.",
            'icon' => 'check-circle',
            'action_url' => route('instructor.courses'),
        ];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Course Has Been Approved!')
            ->greeting("Congratulations, {$notifiable->name}!")
            ->line("Your course **\"{$this->course->title}\"** has been reviewed and approved.")
            ->line('It is now live and visible to students on the platform.')
            ->action('View Your Courses', route('instructor.courses'))
            ->line('Thank you for contributing great content!');
    }
}
