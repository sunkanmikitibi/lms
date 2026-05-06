<div class="bg-white dark:bg-zinc-800 p-8 rounded-2xl border border-zinc-100 dark:border-zinc-800 shadow-sm">
    <div class="mb-8">
        <h3 class="text-xl font-bold text-zinc-900 dark:text-white mb-2">{{ $assignment->title }}</h3>
        <div class="prose prose-zinc dark:prose-invert max-w-none text-zinc-600 dark:text-zinc-400">
            {!! nl2br(e($assignment->description)) !!}
        </div>

        <div class="mt-6 flex flex-wrap gap-4 text-sm">
            <div class="flex items-center gap-2 text-zinc-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Due: {{ $assignment->due_date ? $assignment->due_date->format('M d, Y') : 'No due date' }}</span>
            </div>
            <div class="flex items-center gap-2 text-zinc-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Points: {{ $assignment->max_points }}</span>
            </div>
        </div>
    </div>

    @if ($existingSubmission)
        <div class="bg-zinc-50 dark:bg-zinc-900/50 rounded-xl p-6 border border-zinc-200 dark:border-zinc-700">
            <h4 class="font-bold text-zinc-900 dark:text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Submission Status: <span
                    class="uppercase text-sm ml-2 px-2 py-1 rounded-md {{ $existingSubmission->status === 'graded' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ $existingSubmission->status }}</span>
            </h4>

            @if ($existingSubmission->status === 'graded')
                <div
                    class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-100 dark:border-green-800">
                    <div class="flex justify-between items-start">
                        <div>
                            <p
                                class="text-xs font-bold text-green-600 dark:text-green-400 uppercase tracking-wider mb-1">
                                Grade</p>
                            <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $existingSubmission->grade }}
                                <span class="text-sm font-normal text-zinc-500">/ {{ $assignment->max_points }}</span>
                            </p>
                        </div>
                    </div>
                    @if ($existingSubmission->feedback)
                        <div class="mt-4 pt-4 border-t border-green-200 dark:border-green-800">
                            <p
                                class="text-xs font-bold text-green-600 dark:text-green-400 uppercase tracking-wider mb-1">
                                Feedback</p>
                            <p class="text-zinc-700 dark:text-zinc-300">{{ $existingSubmission->feedback }}</p>
                        </div>
                    @endif
                </div>
            @endif

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Submitted
                        File</label>
                    <a href="{{ Storage::url($existingSubmission->file_path) }}" target="_blank"
                        class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-700 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Download Submission
                    </a>
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Submitted At</label>
                    <p class="text-zinc-600 dark:text-zinc-400">
                        {{ $existingSubmission->submitted_at->format('F d, Y h:i A') }}</p>
                </div>
                @if ($existingSubmission->comments)
                    <div>
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Your
                            Comments</label>
                        <p
                            class="text-zinc-600 dark:text-zinc-400 bg-white dark:bg-zinc-800 p-3 rounded-lg border border-zinc-200 dark:border-zinc-700">
                            {{ $existingSubmission->comments }}</p>
                    </div>
                @endif
            </div>
        </div>
    @else
        <form wire:submit.prevent="submit" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">Upload Submission</label>
                <div x-data="{ isDropping: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true"
                    x-on:livewire-upload-finish="isUploading = false" x-on:livewire-upload-error="isUploading = false"
                    x-on:livewire-upload-progress="progress = $event.detail.progress" class="relative">
                    <div class="border-2 border-dashed rounded-xl p-8 text-center transition-colors"
                        :class="isDropping ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-900/10' :
                            'border-zinc-300 dark:border-zinc-700 hover:border-indigo-400'"
                        @dragover.prevent="isDropping = true" @dragleave.prevent="isDropping = false"
                        @drop.prevent="isDropping = false">
                        <input type="file" wire:model="submissionFile"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">

                        <div class="space-y-2">
                            <svg class="mx-auto h-12 w-12 text-zinc-400" stroke="currentColor" fill="none"
                                viewBox="0 0 48 48" aria-hidden="true">
                                <path
                                    d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-zinc-600 dark:text-zinc-400 justify-center">
                                <span
                                    class="relative cursor-pointer rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                    <span>Upload a file</span>
                                </span>
                                <p class="pl-1">or drag and drop</p>
                            </div>
                            <p class="text-xs text-zinc-500">
                                PDF, DOC, ZIP up to 10MB
                            </p>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div x-show="isUploading" class="mt-4">
                        <div class="h-2 w-full bg-zinc-200 dark:bg-zinc-700 rounded-full overflow-hidden">
                            <div class="h-full bg-indigo-600 transition-all duration-300"
                                :style="'width: ' + progress + '%'"></div>
                        </div>
                    </div>

                    @if ($submissionFile)
                        <div
                            class="mt-4 flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-400 bg-indigo-50 dark:bg-indigo-900/20 p-2 rounded-lg">
                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Selected: {{ $submissionFile->getClientOriginalName() }}
                        </div>
                    @endif

                    @error('submissionFile')
                        <span class="text-red-500 text-sm block mt-2">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label for="comments" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">Comments
                    (Optional)</label>
                <textarea wire:model="comments" id="comments" rows="3"
                    class="w-full rounded-xl border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"
                    placeholder="Add any notes for the instructor..."></textarea>
                @error('comments')
                    <span class="text-red-500 text-sm block mt-2">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all shadow-md shadow-indigo-600/20 flex items-center gap-2"
                    wire:loading.attr="disabled">
                    <svg wire:loading.remove class="w-5 h-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <svg wire:loading class="animate-spin -ml-1 mr-3 h-5 w-5 text-white"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    Submit Assignment
                </button>
            </div>
        </form>
    @endif
</div>
