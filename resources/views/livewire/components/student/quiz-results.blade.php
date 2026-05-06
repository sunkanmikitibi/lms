<div class="max-w-4xl mx-auto py-8 px-4">
    <!-- Score Summary -->
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm p-8 mb-6">
        <div class="text-center">
            @if ($attempt->passed)
                <div
                    class="w-20 h-20 bg-emerald-100 dark:bg-emerald-900/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="material-icons text-4xl text-emerald-600">check_circle</span>
                </div>
                <h2 class="text-3xl font-extrabold text-emerald-600 mb-2">Congratulations!</h2>
                <p class="text-slate-600 dark:text-slate-400">You passed the quiz!</p>
            @else
                <div
                    class="w-20 h-20 bg-red-100 dark:bg-red-900/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="material-icons text-4xl text-red-600">cancel</span>
                </div>
                <h2 class="text-3xl font-extrabold text-red-600 mb-2">Not Quite</h2>
                <p class="text-slate-600 dark:text-slate-400">Keep practicing and try again!</p>
            @endif

            <div class="mt-6 text-6xl font-extrabold text-slate-900 dark:text-white">
                {{ number_format($attempt->score, 1) }}%
            </div>
            <p class="text-slate-500 mt-2">Passing Score: {{ $attempt->quiz->passing_score }}%</p>

            @if ($attempt->completed_at && $attempt->started_at)
                <p class="text-sm text-slate-400 mt-4">
                    Completed in {{ $attempt->started_at->diffInMinutes($attempt->completed_at) }} minutes
                </p>
            @endif
        </div>
    </div>

    <!-- Question Review -->
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm p-8 mb-6">
        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Review Your Answers</h3>

        <div class="space-y-6">
            @foreach ($attempt->quiz->questions as $index => $question)
                @php
                    $userAnswer = $attempt->answers->where('quiz_question_id', $question->id)->first();
                    $correctOption = $question->options->where('is_correct', true)->first();
                    $isCorrect = $userAnswer && $userAnswer->option_id == $correctOption->id;
                @endphp

                <div class="border-b border-slate-100 dark:border-zinc-800 pb-6 last:border-0">
                    <div class="flex items-start gap-3 mb-3">
                        @if ($isCorrect)
                            <span class="material-icons text-emerald-600 mt-1">check_circle</span>
                        @else
                            <span class="material-icons text-red-600 mt-1">cancel</span>
                        @endif
                        <h4 class="flex-1 font-bold text-slate-900 dark:text-white">
                            {{ $index + 1 }}. {{ $question->question_text }}
                        </h4>
                    </div>

                    <div class="ml-8 space-y-2">
                        @foreach ($question->options as $option)
                            @php
                                $isUserAnswer = $userAnswer && $userAnswer->option_id == $option->id;
                                $isCorrectAnswer = $option->is_correct;
                            @endphp

                            <div
                                class="p-3 rounded-xl border {{ $isCorrectAnswer ? 'border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-900/20' : ($isUserAnswer ? 'border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/20' : 'border-slate-200 dark:border-zinc-800') }}">
                                <div class="flex items-center gap-2">
                                    @if ($isCorrectAnswer)
                                        <span class="material-icons text-sm text-emerald-600">check</span>
                                    @elseif($isUserAnswer)
                                        <span class="material-icons text-sm text-red-600">close</span>
                                    @endif
                                    <span
                                        class="text-sm {{ $isCorrectAnswer ? 'text-emerald-900 dark:text-emerald-300 font-bold' : ($isUserAnswer ? 'text-red-900 dark:text-red-300' : 'text-slate-700 dark:text-slate-300') }}">
                                        {{ $option->option_text }}
                                    </span>
                                    @if ($isCorrectAnswer)
                                        <span class="ml-auto text-xs text-emerald-600 font-bold">Correct Answer</span>
                                    @elseif($isUserAnswer)
                                        <span class="ml-auto text-xs text-red-600 font-bold">Your Answer</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Actions -->
    <div class="flex gap-4">
        <a href="{{ route('learn.course', ['course' => $attempt->quiz->lesson->section->course, 'lesson' => $attempt->quiz->lesson->section->lessons->where('order', '>', $attempt->quiz->lesson->order)->first() ?? $attempt->quiz->lesson]) }}"
            class="flex-1 bg-slate-200 dark:bg-zinc-800 hover:bg-slate-300 dark:hover:bg-zinc-700 text-slate-900 dark:text-white font-bold py-4 rounded-2xl text-center transition-colors">
            Continue Learning
        </a>
        @if ($canRetake)
            <button wire:click="retakeQuiz"
                class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl transition-colors">
                Retake Quiz
            </button>
        @endif
    </div>
</div>
