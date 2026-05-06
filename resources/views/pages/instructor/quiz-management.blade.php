<div class="max-w-5xl mx-auto py-8 px-4">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">Manage Quiz</h1>
            <p class="text-slate-500 mt-1">{{ $lesson->title }}</p>
        </div>
        <a href="{{ route('instructor.courses.curriculum', $lesson->section->course) }}"
            class="text-sm font-bold text-slate-600 hover:text-indigo-600 flex items-center gap-2 transition-colors"
            wire:navigate>
            <span class="material-icons text-sm">arrow_back</span>
            Back to Curriculum
        </a>
    </div>

    <livewire:components.instructor.quiz-builder :lesson="$lesson" />
</div>
