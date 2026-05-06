<?php

namespace App\Notifications;

use App\Models\AssignmentSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AssignmentGraded extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected AssignmentSubmission $submission) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => 'Assignment Graded',
            'message' => "Your submission for \"{$this->submission->assignment->title}\" has been graded. Score: {$this->submission->grade}",
            'icon' => 'academic-cap',
            'action_url' => route('student.dashboard'),
        ];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Assignment Has Been Graded')
            ->greeting("Hi {$notifiable->name},")
            ->line("Your submission for **\"{$this->submission->assignment->title}\"** has been graded.")
            ->line("**Score:** {$this->submission->grade}")
            ->action('View Dashboard', route('student.dashboard'))
            ->line('Keep up the great work!');
    }
}
