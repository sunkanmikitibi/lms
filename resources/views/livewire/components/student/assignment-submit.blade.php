<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm p-8">
        <div class="mb-6">
            <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ $assignment->title }}</h2>
            @if ($assignment->description)
                <p class="text-slate-600 dark:text-slate-400 mt-2">{{ $assignment->description }}</p>
            @endif
        </div>

        <div class="grid grid-cols-2 gap-4 mb-8">
            @if ($assignment->due_date)
                <div class="bg-slate-50 dark:bg-zinc-800/50 rounded-2xl p-4">
                    <span class="material-icons text-slate-400">event</span>
                    <p class="text-sm font-bold text-slate-900 dark:text-white mt-2">
                        Due: {{ $assignment->due_date->format('M d, Y h:i A') }}
                    </p>
                    @if ($assignment->isOverdue())
                        <p class="text-xs text-red-600 mt-1">Overdue</p>
                    @endif
                </div>
            @endif
            <div class="bg-slate-50 dark:bg-zinc-800/50 rounded-2xl p-4">
                <span class="material-icons text-slate-400">grade</span>
                <p class="text-sm font-bold text-slate-900 dark:text-white mt-2">
                    Max Points: {{ $assignment->max_points }}
                </p>
            </div>
        </div>

        @if ($existingSubmission)
            <!-- Existing Submission -->
            <div
                class="bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 dark:border-indigo-800 rounded-2xl p-6 mb-6">
                <h3 class="font-bold text-indigo-900 dark:text-indigo-300 mb-3">Your Submission</h3>
                <div class="space-y-2 text-sm">
                    <p class="text-indigo-800 dark:text-indigo-400">
                        <span class="font-bold">Submitted:</span>
                        {{ $existingSubmission->submitted_at->diffForHumans() }}
                    </p>
                    <p class="text-indigo-800 dark:text-indigo-400">
                        <span class="font-bold">Status:</span>
                        @if ($existingSubmission->isGraded())
                            <span class="text-emerald-600 font-bold">Graded</span>
                        @else
                            <span class="text-amber-600 font-bold">Pending Review</span>
                        @endif
                    </p>
                    @if ($existingSubmission->isGraded())
                        <p class="text-indigo-800 dark:text-indigo-400">
                            <span class="font-bold">Grade:</span>
                            {{ $existingSubmission->grade }}/{{ $assignment->max_points }}
                        </p>
                        @if ($existingSubmission->feedback)
                            <div class="mt-3 p-3 bg-white dark:bg-zinc-800 rounded-xl">
                                <p class="font-bold text-slate-900 dark:text-white mb-1">Instructor Feedback:</p>
                                <p class="text-slate-700 dark:text-slate-300">{{ $existingSubmission->feedback }}</p>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        @endif

        <!-- Upload Form -->
        <form wire:submit="submit" class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-slate-900 dark:text-white mb-2">
                    Upload File {{ $existingSubmission ? '(Resubmit)' : '' }}
                </label>
                <input type="file" wire:model="file"
                    class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900/20 dark:file:text-indigo-400">
                @error('file')
                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                @enderror
                <p class="text-xs text-slate-500 mt-2">Maximum file size: 10MB</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-900 dark:text-white mb-2">
                    Comments (Optional)
                </label>
                <textarea wire:model="comments" rows="4"
                    class="w-full px-4 py-2 border border-slate-200 dark:border-zinc-700 rounded-xl bg-white dark:bg-zinc-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                    placeholder="Add any comments or notes for your instructor..."></textarea>
                @error('comments')
                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl transition-colors"
                wire:loading.attr="disabled">
                <span
                    wire:loading.remove>{{ $existingSubmission ? 'Resubmit Assignment' : 'Submit Assignment' }}</span>
                <span wire:loading>Uploading...</span>
            </button>
        </form>

        @if (session()->has('message'))
            <div
                class="mt-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 p-4 rounded-xl">
                <p class="text-sm text-emerald-800 dark:text-emerald-400 font-medium">{{ session('message') }}</p>
            </div>
        @endif
    </div>
</div>
