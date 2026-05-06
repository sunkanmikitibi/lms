<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAnswer;
use App\Models\User;

class QuizGradingService
{
    public function gradeAttempt(QuizAttempt $attempt): void
    {
        $quiz = $attempt->quiz;
        $totalQuestions = $quiz->questions()->count();
        $correctAnswers = 0;

        foreach ($attempt->answers as $answer) {
            $question = $answer->question;
            $selectedOption = $answer->option;

            if ($selectedOption && $selectedOption->is_correct) {
                $correctAnswers++;
            }
        }

        $scorePercentage = $totalQuestions > 0 
            ? ($correctAnswers / $totalQuestions) * 100 
            : 0;

        $attempt->update([
            'score' => $scorePercentage,
            'passed' => $scorePercentage >= $quiz->passing_score,
            'completed_at' => now(),
        ]);
    }

    public function createAttempt(Quiz $quiz, User $user, array $answers): QuizAttempt
    {
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'started_at' => now(),
        ]);

        foreach ($answers as $questionId => $optionId) {
            QuizAnswer::create([
                'quiz_attempt_id' => $attempt->id,
                'quiz_question_id' => $questionId,
                'quiz_option_id' => $optionId,
            ]);
        }

        $this->gradeAttempt($attempt);

        return $attempt;
    }

    public function canRetake(Quiz $quiz, User $user): bool
    {
        if ($quiz->max_attempts === null) {
            return true;
        }

        $attemptCount = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->count();

        return $attemptCount < $quiz->max_attempts;
    }

    public function getBestScore(Quiz $quiz, User $user): ?float
    {
        return QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->max('score');
    }
}
