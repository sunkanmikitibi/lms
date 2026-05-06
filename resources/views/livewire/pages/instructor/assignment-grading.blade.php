<div class="p-6 lg:p-12 bg-zinc-50 dark:bg-zinc-900 min-h-screen">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <a href="{{ route('instructor.courses.curriculum', $assignment->lesson->section->course_id) }}"
                    class="text-sm font-medium text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-300 transition-colors flex items-center gap-2 mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Curriculum
                </a>
                <h1 class="text-3xl font-bold text-zinc-900 dark:text-white">{{ $assignment->title }}</h1>
                <p class="text-zinc-500 mt-1">Due:
                    {{ $assignment->due_date ? $assignment->due_date->format('M d, Y') : 'No due date' }} &bull; Max
                    Points: {{ $assignment->max_points }}</p>
            </div>

            <div class="flex gap-2">
                <select wire:model.live="filterStatus"
                    class="rounded-lg border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="all">All Submissions</option>
                    <option value="pending">Pending Review</option>
                    <option value="graded">Graded</option>
                </select>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div
                class="bg-white dark:bg-zinc-800 p-6 rounded-2xl border border-zinc-100 dark:border-zinc-800 shadow-sm">
                <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider mb-2">Total Submissions</p>
                <p class="text-3xl font-bold text-zinc-900 dark:text-white">{{ $assignment->submissions()->count() }}
                </p>
            </div>
            <div
                class="bg-white dark:bg-zinc-800 p-6 rounded-2xl border border-zinc-100 dark:border-zinc-800 shadow-sm">
                <p class="text-xs font-bold text-yellow-600 uppercase tracking-wider mb-2">Pending Review</p>
                <p class="text-3xl font-bold text-zinc-900 dark:text-white">
                    {{ $assignment->submissions()->where('status', 'pending')->count() }}</p>
            </div>
            <div
                class="bg-white dark:bg-zinc-800 p-6 rounded-2xl border border-zinc-100 dark:border-zinc-800 shadow-sm">
                <p class="text-xs font-bold text-green-600 uppercase tracking-wider mb-2">Graded</p>
                <p class="text-3xl font-bold text-zinc-900 dark:text-white">
                    {{ $assignment->submissions()->where('status', 'graded')->count() }}</p>
            </div>
        </div>

        <!-- Submissions Table -->
        <div
            class="bg-white dark:bg-zinc-800 rounded-2xl border border-zinc-100 dark:border-zinc-800 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-100 dark:border-zinc-800">
                            <th class="px-6 py-4 text-xs font-bold text-zinc-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-4 text-xs font-bold text-zinc-500 uppercase tracking-wider">Submitted At
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-zinc-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-zinc-500 uppercase tracking-wider">Grade</th>
                            <th class="px-6 py-4 text-xs font-bold text-zinc-500 uppercase tracking-wider text-right">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse ($submissions as $submission)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center text-xs font-bold text-indigo-700 dark:text-indigo-300">
                                            {{ $submission->user->initials() }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-zinc-900 dark:text-white">
                                                {{ $submission->user->name }}</p>
                                            <p class="text-xs text-zinc-500">{{ $submission->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-zinc-600 dark:text-zinc-400">
                                    {{ $submission->submitted_at->format('M d, Y h:i A') }}
                                    @if ($assignment->due_date && $submission->submitted_at->gt($assignment->due_date))
                                        <span
                                            class="ml-2 text-xs font-bold text-red-500 bg-red-50 dark:bg-red-900/20 px-2 py-0.5 rounded">LATE</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $submission->status === 'graded' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400' }}">
                                        {{ ucfirst($submission->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-zinc-900 dark:text-white">
                                    @if ($submission->status === 'graded')
                                        {{ $submission->grade }} / {{ $assignment->max_points }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button wire:click="openGradingModal({{ $submission->id }})"
                                        class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 font-medium text-sm">
                                        {{ $submission->status === 'graded' ? 'Edit Grade' : 'Grade Submission' }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-zinc-500">
                                    No submissions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($submissions->hasPages())
                <div class="px-6 py-4 border-t border-zinc-100 dark:border-zinc-800">
                    {{ $submissions->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Grading Modal -->
    @if ($isGradingModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="closeGradingModal"></div>

            <div
                class="relative bg-white dark:bg-zinc-800 rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto shadow-xl">
                @php
                    $gradingSubmission = \App\Models\AssignmentSubmission::find($gradingSubmissionId);
                @endphp

                <div
                    class="p-6 border-b border-zinc-100 dark:border-zinc-800 flex justify-between items-center sticky top-0 bg-white dark:bg-zinc-800 z-10">
                    <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Grade Submission:
                        {{ $gradingSubmission->user->name }}</h2>
                    <button wire:click="closeGradingModal"
                        class="text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Submission Details -->
                    <div class="bg-zinc-50 dark:bg-zinc-900/50 p-4 rounded-xl space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-zinc-500">Submitted At:</span>
                            <span
                                class="text-sm text-zinc-900 dark:text-white">{{ $gradingSubmission->submitted_at->format('M d, Y h:i A') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-zinc-500">File:</span>
                            <a href="{{ Storage::url($gradingSubmission->file_path) }}" target="_blank"
                                class="text-sm font-medium text-indigo-600 hover:text-indigo-700 flex items-center gap-1">
                                Download File
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>
                        @if ($gradingSubmission->comments)
                            <div class="pt-2 border-t border-zinc-200 dark:border-zinc-700">
                                <span class="block text-sm font-medium text-zinc-500 mb-1">Student Comments:</span>
                                <p class="text-sm text-zinc-700 dark:text-zinc-300 italic">
                                    "{{ $gradingSubmission->comments }}"</p>
                            </div>
                        @endif
                    </div>

                    <!-- Grading Form -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Grade (Max:
                                {{ $assignment->max_points }})</label>
                            <input type="number" wire:model="grade" min="0" max="{{ $assignment->max_points }}"
                                class="w-full rounded-xl border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
                            @error('grade')
                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label
                                class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Feedback</label>
                            <textarea wire:model="feedback" rows="4"
                                class="w-full rounded-xl border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-white focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Provide feedback to the student..."></textarea>
                            @error('feedback')
                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div
                    class="p-6 border-t border-zinc-100 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/50 flex justify-end gap-3 rounded-b-2xl">
                    <button wire:click="closeGradingModal"
                        class="px-4 py-2 text-zinc-700 dark:text-zinc-300 font-medium hover:bg-zinc-200 dark:hover:bg-zinc-700 rounded-lg transition-colors">
                        Cancel
                    </button>
                    <button wire:click="saveGrade"
                        class="px-6 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                        Save Grade
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
