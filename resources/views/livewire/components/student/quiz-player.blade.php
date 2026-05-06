<div class="max-w-4xl mx-auto py-8 px-4">
    @if (!$quizStarted)
        <!-- Quiz Introduction -->
        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm p-8">
            <div class="text-center mb-8">
                <span class="material-icons text-6xl text-indigo-600">quiz</span>
                <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white mt-4">{{ $quiz->title }}</h2>
                <p class="text-slate-600 dark:text-slate-400 mt-2">{{ $quiz->description }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-8">
                <div class="bg-slate-50 dark:bg-zinc-800/50 rounded-2xl p-4 text-center">
                    <span class="material-icons text-2xl text-slate-400">help_outline</span>
                    <p class="text-sm font-bold text-slate-900 dark:text-white mt-2">{{ $quiz->questions()->count() }}
                        Questions</p>
                </div>
                @if ($quiz->time_limit)
                    <div class="bg-slate-50 dark:bg-zinc-800/50 rounded-2xl p-4 text-center">
                        <span class="material-icons text-2xl text-slate-400">schedule</span>
                        <p class="text-sm font-bold text-slate-900 dark:text-white mt-2">{{ $quiz->time_limit }} Minutes
                        </p>
                    </div>
                @endif
                <div class="bg-slate-50 dark:bg-zinc-800/50 rounded-2xl p-4 text-center">
                    <span class="material-icons text-2xl text-slate-400">emoji_events</span>
                    <p class="text-sm font-bold text-slate-900 dark:text-white mt-2">{{ $quiz->passing_score }}% to Pass
                    </p>
                </div>
                @if ($quiz->max_attempts)
                    <div class="bg-slate-50 dark:bg-zinc-800/50 rounded-2xl p-4 text-center">
                        <span class="material-icons text-2xl text-slate-400">replay</span>
                        <p class="text-sm font-bold text-slate-900 dark:text-white mt-2">{{ $quiz->max_attempts }}
                            Attempts</p>
                    </div>
                @endif
            </div>

            @if ($bestScore !== null)
                <div
                    class="bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 dark:border-indigo-800 rounded-2xl p-4 mb-6">
                    <p class="text-sm text-indigo-900 dark:text-indigo-300">
                        <span class="font-bold">Your Best Score:</span> {{ number_format($bestScore, 1) }}%
                    </p>
                </div>
            @endif

            @if ($canRetake)
                <button wire:click="startQuiz"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl transition-colors">
                    Start Quiz
                </button>
            @else
                <div
                    class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl p-4 text-center">
                    <p class="text-red-900 dark:text-red-300 font-bold">Maximum attempts reached</p>
                </div>
            @endif
        </div>
    @else
        <!-- Quiz Questions -->
        <form wire:submit="submitQuiz">
            <div
                class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm p-8 mb-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ $quiz->title }}</h2>
                    @if ($timeRemaining !== null)
                        <div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
                            <span class="material-icons">schedule</span>
                            <span class="font-bold">{{ $timeRemaining }} min remaining</span>
                        </div>
                    @endif
                </div>

                <div class="space-y-8">
                    @foreach ($questions as $index => $question)
                        <div class="border-b border-slate-100 dark:border-zinc-800 pb-6 last:border-0">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4">
                                {{ $index + 1 }}. {{ $question->question_text }}
                            </h3>
                            <div class="space-y-3">
                                @foreach ($question->options as $option)
                                    <label
                                        class="flex items-center gap-3 p-4 rounded-xl border border-slate-200 dark:border-zinc-800 hover:bg-slate-50 dark:hover:bg-zinc-800/50 cursor-pointer transition-colors">
                                        <input type="radio" wire:model="answers.{{ $question->id }}"
                                            value="{{ $option->id }}"
                                            class="w-5 h-5 text-indigo-600 focus:ring-indigo-600">
                                        <span class="text-slate-900 dark:text-white">{{ $option->option_text }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl transition-colors"
                onclick="return confirm('Are you sure you want to submit? You cannot change your answers after submission.')">
                Submit Quiz
            </button>
        </form>
    @endif
</div>
