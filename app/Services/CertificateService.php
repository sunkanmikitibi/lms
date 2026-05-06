<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\User;
use App\Models\Course;
use App\Notifications\AchievementEarned;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateService
{
    public function issue(User $user, Course $course)
    {
        // Check if already issued
        $existing = Certificate::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $certificateNumber = 'CERT-' . strtoupper(Str::random(12));
        $certificate = Certificate::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'certificate_number' => $certificateNumber,
            'issued_at' => now(),
        ]);

        $user->notify(new AchievementEarned(
            'New Certificate Earned!',
            "Congratulations! You've earned a certificate for completing {$course->title}",
            'trophy'
        ));

        return $certificate;
    }

    public function generatePDF(Certificate $certificate)
    {
        $data = [
            'certificate' => $certificate,
            'user' => $certificate->user,
            'course' => $certificate->course,
            'issueDate' => $certificate->issued_at->format('F d, Y'),
            'certificateNumber' => $certificate->certificate_number,
        ];

        $pdf = Pdf::loadView('certificates.template', $data);
        $pdf->setPaper('a4', 'landscape');

        return $pdf;
    }

    public function shouldIssueCertificate(User $user, Course $course): bool
    {
        // Check if user has completed all lessons
        $totalLessons = $course->sections()->withCount('lessons')->get()->sum('lessons_count');
        
        if ($totalLessons === 0) {
            return false;
        }

        $enrollment = $user->enrollments()->where('course_id', $course->id)->first();
        
        if (!$enrollment) {
            return false;
        }

        $completedLessons = $enrollment->progress()->count();

        return $completedLessons >= $totalLessons;
    }
}
