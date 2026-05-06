<div class="max-w-6xl mx-auto py-8 px-4">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">Grade Submissions</h1>
            <p class="text-slate-500 mt-1">{{ $assignment->title }}</p>
        </div>
        <a href="{{ route('instructor.courses.curriculum', $assignment->lesson->section->course) }}"
            class="text-sm font-bold text-slate-600 hover:text-indigo-600 flex items-center gap-2 transition-colors"
            wire:navigate>
            <span class="material-icons text-sm">arrow_back</span>
            Back to Curriculum
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Submissions List -->
        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm p-6">
            <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Submissions ({{ $submissions->count() }})
            </h2>

            <div class="space-y-3">
                @forelse($submissions as $submission)
                    <div class="border border-slate-200 dark:border-zinc-800 rounded-2xl p-4 hover:bg-slate-50 dark:hover:bg-zinc-800/50 transition-colors cursor-pointer"
                        wire:click="selectSubmission({{ $submission->id }})">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-bold text-slate-900 dark:text-white">{{ $submission->user->name }}</h3>
                                <p class="text-xs text-slate-500 mt-1">{{ $submission->submitted_at->diffForHumans() }}
                                </p>
                                @if ($submission->comments)
                                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-2 line-clamp-2">
                                        {{ $submission->comments }}</p>
                                @endif
                            </div>
                            <div class="ml-4">
                                @if ($submission->isGraded())
                                    <span
                                        class="px-3 py-1 bg-emerald-100 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 rounded-lg text-xs font-bold">
                                        {{ $submission->grade }}/{{ $assignment->max_points }}
                                    </span>
                                @else
                                    <span
                                        class="px-3 py-1 bg-amber-100 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 rounded-lg text-xs font-bold">
                                        Pending
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <span class="material-icons text-6xl text-slate-300 dark:text-zinc-700">assignment</span>
                        <p class="text-slate-500 mt-4">No submissions yet</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Grading Panel -->
        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm p-6">
            @if ($selectedSubmission)
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Grade Submission</h2>

                <div class="space-y-4 mb-6">
                    <div>
                        <p class="text-sm text-slate-500">Student</p>
                        <p class="font-bold text-slate-900 dark:text-white">{{ $selectedSubmission->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Submitted</p>
                        <p class="font-bold text-slate-900 dark:text-white">
                            {{ $selectedSubmission->submitted_at->format('M d, Y h:i A') }}</p>
                    </div>
                    @if ($selectedSubmission->comments)
                        <div>
                            <p class="text-sm text-slate-500">Student Comments</p>
                            <p class="text-slate-700 dark:text-slate-300">{{ $selectedSubmission->comments }}</p>
                        </div>
                    @endif
                    <div>
                        <button wire:click="downloadFile({{ $selectedSubmission->id }})"
                            class="flex items-center gap-2 text-indigo-600 hover:text-indigo-700 font-bold">
                            <span class="material-icons text-sm">download</span>
                            Download Submission
                        </button>
                    </div>
                </div>

                <form wire:submit="saveGrade" class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-900 dark:text-white mb-2">
                            Grade (out of {{ $assignment->max_points }})
                        </label>
                        <input type="number" wire:model="grade" min="0" max="{{ $assignment->max_points }}"
                            class="w-full px-4 py-2 border border-slate-200 dark:border-zinc-700 rounded-xl bg-white dark:bg-zinc-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                            required>
                        @error('grade')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-900 dark:text-white mb-2">
                            Feedback
                        </label>
                        <textarea wire:model="feedback" rows="6"
                            class="w-full px-4 py-2 border border-slate-200 dark:border-zinc-700 rounded-xl bg-white dark:bg-zinc-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                            placeholder="Provide feedback to the student..."></textarea>
                        @error('feedback')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-2xl transition-colors">
                        Save Grade
                    </button>
                </form>
            @else
                <div class="text-center py-12">
                    <span class="material-icons text-6xl text-slate-300 dark:text-zinc-700">grading</span>
                    <p class="text-slate-500 mt-4">Select a submission to grade</p>
                </div>
            @endif
        </div>
    </div>

    @if (session()->has('message'))
        <div
            class="fixed bottom-4 right-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 p-4 rounded-xl shadow-lg">
            <p class="text-sm text-emerald-800 dark:text-emerald-400 font-medium">{{ session('message') }}</p>
        </div>
    @endif
</div>
