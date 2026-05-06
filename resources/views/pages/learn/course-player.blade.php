<div class="flex h-screen bg-white dark:bg-zinc-900 overflow-hidden">
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Top Bar -->
        <header
            class="bg-white dark:bg-zinc-800 border-b border-zinc-200 dark:border-zinc-700 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button wire:click="toggleSidebar"
                    class="lg:hidden p-2 -ml-2 text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition-colors">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <a href="{{ route('courses.show', $course) }}"
                    class="text-zinc-500 hover:text-zinc-900 dark:hover:text-white" wire:navigate>
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h1 class="text-lg font-bold text-zinc-900 dark:text-white truncate">{{ $course->title }}</h1>
            </div>
            <div class="flex items-center gap-2">
                @if ($enrollment->completed_at)
                    @php
                        $certificate = \App\Models\Certificate::where('user_id', auth()->id())
                            ->where('course_id', $course->id)
                            ->first();
                    @endphp
                    @if ($certificate)
                        <a href="{{ route('certificates.download', $certificate) }}"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg bg-green-100 text-green-700 hover:bg-green-200 dark:bg-green-900/30 dark:text-green-400 dark:hover:bg-green-900/50 transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Download Certificate
                        </a>
                    @endif
                @endif
                @if ($currentLesson)
                    <button wire:click="toggleComplete"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ in_array($currentLesson->id, $completedLessons) ? 'bg-green-100 text-green-700 hover:bg-green-200 dark:bg-green-900/30 dark:text-green-400' : 'bg-indigo-600 text-white hover:bg-indigo-700 shadow-md shadow-indigo-600/20' }}">
                        @if (in_array($currentLesson->id, $completedLessons))
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Completed
                        @else
                            Mark as Complete
                        @endif
                    </button>
                    @if (auth()->id() !== $course->instructor_id)
                        <button wire:click="messageInstructor"
                            class="ml-2 inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg bg-zinc-100 text-zinc-700 hover:bg-zinc-200 dark:bg-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-600 transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                                </path>
                            </svg>
                            Message Instructor
                        </button>
                    @endif
                @endif
            </div>
        </header>

        <!-- Player Area -->
        <main class="flex-1 overflow-y-auto p-6 md:p-12">
            @if ($currentLesson)
                <div class="max-w-4xl mx-auto">
                    <h2 class="text-3xl font-bold text-zinc-900 dark:text-white mb-2">{{ $currentLesson->title }}</h2>
                    <div class="flex items-center gap-4 mb-8 text-sm text-zinc-500">
                        <span
                            class="bg-zinc-100 dark:bg-zinc-800 px-2 py-1 rounded uppercase font-bold tracking-wider text-[10px]">{{ $currentLesson->type }}</span>
                        <span>{{ $currentLesson->duration }} minutes</span>
                    </div>

                    @if ($currentLesson->type === 'video')
                        @php $embedUrl = $currentLesson->getVideoEmbedUrl(); @endphp

                        <div
                            class="aspect-video bg-black rounded-2xl overflow-hidden shadow-2xl mb-8 border border-zinc-800">
                            @if ($embedUrl)
                                <iframe src="{{ $embedUrl }}" class="w-full h-full border-0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen>
                                </iframe>
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-zinc-600">
                                    <svg class="h-16 w-16 mb-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M21 12.a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="text-[10px] uppercase tracking-[0.3em] font-black text-zinc-500">Video
                                        Content</p>
                                    <div class="mt-4 prose prose-invert prose-sm text-zinc-400 px-12 text-center">
                                        {{ $currentLesson->content }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    @elseif($currentLesson->type === 'quiz')
                        <div
                            class="bg-white dark:bg-zinc-800 p-8 rounded-2xl border border-zinc-100 dark:border-zinc-800 shadow-sm mb-8">
                            @if ($quiz)
                                @if (!$showQuizResults)
                                    <div class="space-y-8">
                                        @foreach ($quiz->questions as $index => $question)
                                            <div class="space-y-4">
                                                <h3 class="text-lg font-bold text-zinc-900 dark:text-white">
                                                    {{ $index + 1 }}. {{ $question->question_text }}
                                                </h3>
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                                    @foreach ($question->options as $option)
                                                        <label
                                                            class="flex items-center gap-3 p-4 border border-zinc-200 dark:border-zinc-700 rounded-xl cursor-pointer hover:border-indigo-500 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-all {{ ($quizAnswers[$question->id] ?? null) == $option->id ? 'bg-indigo-50 dark:bg-indigo-900/10 border-indigo-500 ring-1 ring-indigo-500' : '' }}">
                                                            <input type="radio"
                                                                wire:model="quizAnswers.{{ $question->id }}"
                                                                value="{{ $option->id }}" class="hidden">
                                                            <div
                                                                class="w-5 h-5 flex-shrink-0 border-2 rounded-full flex items-center justify-center {{ ($quizAnswers[$question->id] ?? null) == $option->id ? 'border-indigo-600 bg-indigo-600' : 'border-zinc-300 dark:border-zinc-600' }}">
                                                                @if (($quizAnswers[$question->id] ?? null) == $option->id)
                                                                    <div class="w-2 h-2 bg-white rounded-full"></div>
                                                                @endif
                                                            </div>
                                                            <span
                                                                class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $option->option_text }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach

                                        <div class="pt-6 border-t border-zinc-100 dark:border-zinc-800">
                                            <button wire:click="submitQuiz"
                                                class="w-full md:w-auto px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all shadow-md shadow-indigo-600/20">
                                                Submit Quiz
                                            </button>
                                        </div>
                                    </div>
                                @else
                                    <div class="space-y-8 text-center py-8">
                                        <div
                                            class="w-24 h-24 mx-auto bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center mb-4">
                                            @if ($quizResults['passed'])
                                                <svg class="w-12 h-12" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            @else
                                                <svg class="w-12 h-12 text-yellow-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                </svg>
                                            @endif
                                        </div>
                                        <div>
                                            <h3 class="text-2xl font-bold text-zinc-900 dark:text-white">
                                                {{ $quizResults['passed'] ? 'Quiz Completed!' : 'Keep Practicing!' }}
                                            </h3>
                                            <p class="text-zinc-500 mt-2">You scored {{ $quizResults['score'] }}%
                                                ({{ $quizResults['correct_count'] }}/{{ $quizResults['total_count'] }})
                                            </p>
                                        </div>
                                        <div
                                            class="max-w-md mx-auto space-y-4 text-left border-t border-zinc-100 dark:border-zinc-800 pt-8">
                                            @foreach ($quizResults['details'] as $detail)
                                                <div
                                                    class="flex items-start gap-3 p-3 rounded-lg {{ $detail['is_correct'] ? 'bg-green-50 dark:bg-green-900/10' : 'bg-red-50 dark:bg-red-900/10' }}">
                                                    <div class="mt-1">
                                                        @if ($detail['is_correct'])
                                                            <svg class="w-4 h-4 text-green-500" fill="currentColor"
                                                                viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                        @else
                                                            <svg class="w-4 h-4 text-red-500" fill="currentColor"
                                                                viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <p class="text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                            {{ $detail['question'] }}</p>
                                                        <p class="text-[10px] text-zinc-500 mt-1">Correct:
                                                            {{ $detail['correct_answer'] }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="pt-4 flex gap-4 justify-center">
                                            <button wire:click="resetQuiz"
                                                class="px-6 py-2 border border-zinc-200 dark:border-zinc-700 rounded-lg text-sm font-medium hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors">
                                                Retake Quiz
                                            </button>
                                            @if ($quizResults['passed'] && $currentLesson->nextLesson())
                                                <button wire:click="nextLesson"
                                                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition-colors">
                                                    Continue Learning
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-12 text-zinc-500">
                                    <p>No quiz data found for this lesson.</p>
                                </div>
                            @endif
                        </div>
                    @elseif($currentLesson->type === 'assignment' || $currentLesson->assignment)
                        <livewire:pages.learn.lesson-assignment :lesson="$currentLesson" :key="'assignment-' . $currentLesson->id" />
                    @else
                        <div
                            class="bg-white dark:bg-zinc-800/50 p-8 rounded-2xl border border-zinc-100 dark:border-zinc-800 prose prose-zinc dark:prose-invert max-w-none shadow-sm">
                            {!! nl2br(e($currentLesson->content)) !!}
                        </div>
                    @endif

                    <!-- Navigation Buttons -->
                    <div
                        class="mt-12 flex items-center justify-between border-t border-zinc-200 dark:border-zinc-800 pt-8">
                        @php
                            $previousLesson = $currentLesson?->previousLesson();
                            $nextLesson = $currentLesson?->nextLesson();
                        @endphp

                        <button wire:click="previousLesson" @disabled(!$previousLesson)
                            class="inline-flex items-center px-4 py-2 border border-zinc-300 dark:border-zinc-700 text-sm font-medium rounded-lg text-zinc-700 dark:text-zinc-300 bg-white dark:bg-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7" />
                            </svg>
                            Previous
                        </button>

                        <button wire:click="nextLesson" @disabled(!$nextLesson)
                            class="inline-flex items-center px-4 py-2 border border-zinc-300 dark:border-zinc-700 text-sm font-medium rounded-lg text-zinc-700 dark:text-zinc-300 bg-white dark:bg-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                            Next
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            @else
                <div class="flex flex-col items-center justify-center h-full text-zinc-500">
                    <svg class="w-16 h-16 mb-4 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <p>Select a lesson from the curriculum to start learning.</p>
                </div>
            @endif
        </main>
    </div>

    <!-- Sidebar Curriculum Area -->
    <aside
        class="fixed inset-y-0 right-0 z-50 w-80 border-l border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900 flex flex-col overflow-hidden transition-transform duration-300 lg:translate-x-0 lg:static {{ $showSidebar ? 'translate-x-0' : 'translate-x-full' }}">
        <!-- Mobile Overlay -->
        <div x-show="$wire.showSidebar" x-on:click="$wire.toggleSidebar()"
            class="lg:hidden fixed inset-0 bg-black/20 backdrop-blur-sm -ml-80" aria-hidden="true"></div>

        <!-- Sidebar Content -->
        <div class="relative flex-1 flex flex-col overflow-hidden bg-inherit">
            <!-- Sidebar Tabs -->
            <div class="flex border-b border-zinc-200 dark:border-zinc-700">
                <button wire:click="$set('activeTab', 'content')"
                    class="flex-1 px-4 py-3 text-xs font-bold uppercase tracking-widest transition-colors {{ $activeTab === 'content' ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-zinc-500 hover:text-zinc-700' }}">
                    Content
                </button>
                <button wire:click="$set('activeTab', 'notes')"
                    class="flex-1 px-4 py-3 text-xs font-bold uppercase tracking-widest transition-colors {{ $activeTab === 'notes' ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-zinc-500 hover:text-zinc-700' }}">
                    Notes
                </button>
                <button wire:click="$set('activeTab', 'resources')"
                    class="flex-1 px-4 py-3 text-xs font-bold uppercase tracking-widest transition-colors {{ $activeTab === 'resources' ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-zinc-500 hover:text-zinc-700' }}">
                    Resources
                </button>
                <button wire:click="$set('activeTab', 'discussion')"
                    class="flex-1 px-4 py-3 text-xs font-bold uppercase tracking-widest transition-colors {{ $activeTab === 'discussion' ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-zinc-500 hover:text-zinc-700' }}">
                    Rules & Q&A
                </button>
            </div>

            @if ($activeTab === 'content')
                <div class="flex-1 flex flex-col overflow-hidden">
                    <div class="p-6 border-b border-zinc-200 dark:border-zinc-700">
                        <h3 class="font-bold text-zinc-900 dark:text-white">Course Content</h3>
                        <div class="mt-4 bg-zinc-200 dark:bg-zinc-800 h-2 rounded-full overflow-hidden">
                            <div class="bg-indigo-600 h-full transition-all duration-500"
                                style="width: {{ (count($completedLessons) / max(1, $course->sections->flatMap->lessons->count())) * 100 }}%">
                            </div>
                        </div>
                        <p class="text-xs text-zinc-500 mt-2">{{ count($completedLessons) }} of
                            {{ $course->sections->flatMap->lessons->count() }} lessons completed</p>
                    </div>

                    <nav class="flex-1 overflow-y-auto">
                        @foreach ($course->sections as $section)
                            <div class="border-b border-zinc-100 dark:border-zinc-800/50">
                                <div
                                    class="px-6 py-4 bg-zinc-100 dark:bg-zinc-800/50 text-xs font-bold text-zinc-500 uppercase tracking-widest">
                                    {{ $section->title }}
                                </div>
                                @foreach ($section->lessons as $lesson)
                                    <button wire:click="selectLesson({{ $lesson->id }})"
                                        class="w-full text-left px-6 py-4 transition-colors hover:bg-white dark:hover:bg-zinc-800 flex items-start gap-3 {{ $currentLesson?->id === $lesson->id ? 'bg-white dark:bg-zinc-800 border-l-4 border-indigo-600' : '' }}">
                                        <div class="mt-0.5">
                                            @if (in_array($lesson->id, $completedLessons))
                                                <svg class="w-4 h-4 text-green-500" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            @elseif($lesson->type === 'video')
                                                <svg class="w-4 h-4 text-zinc-400" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M21 12.a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            @else
                                                <svg class="w-4 h-4 text-zinc-400" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span
                                                class="text-sm font-medium {{ $currentLesson?->id === $lesson->id ? 'text-indigo-600 dark:text-indigo-400' : 'text-zinc-700 dark:text-zinc-300' }} truncate">{{ $lesson->title }}</span>
                                            <span class="text-[10px] text-zinc-500 uppercase">{{ $lesson->duration }}
                                                min</span>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        @endforeach
                    </nav>
                </div>
            @elseif($activeTab === 'notes')
                <div class="flex-1 flex flex-col p-6 overflow-hidden">
                    <h3 class="font-bold text-zinc-900 dark:text-white mb-4">Lesson Notes</h3>
                    <textarea wire:model="userNote"
                        class="flex-1 w-full p-4 text-sm bg-white dark:bg-zinc-800 border-zinc-200 dark:border-zinc-700 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 resize-none dark:text-zinc-300 placeholder-zinc-400"
                        placeholder="Capture your thoughts, key takeaways, or questions..."></textarea>
                    <div class="mt-4 flex justify-end">
                        <button wire:click="saveNote"
                            class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                            Save Note
                        </button>
                    </div>
                </div>
            @elseif($activeTab === 'resources')
                <div class="flex-1 flex flex-col p-6 overflow-y-auto">
                    <h3 class="font-bold text-zinc-900 dark:text-white mb-4">Resources</h3>
                    @if ($currentLesson && $currentLesson->attachments->count() > 0)
                        <div class="space-y-3">
                            @foreach ($currentLesson->attachments as $attachment)
                                <a href="{{ Storage::url($attachment->file_path) }}" target="_blank"
                                    class="flex items-center gap-3 p-3 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-xl hover:border-indigo-500 transition-colors group">
                                    <div
                                        class="p-2 bg-zinc-100 dark:bg-zinc-700 rounded-lg text-zinc-500 group-hover:text-indigo-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300 truncate">
                                            {{ $attachment->file_name }}</p>
                                        <p class="text-[10px] text-zinc-500 uppercase">{{ $attachment->file_size }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center h-48 text-zinc-500 text-center">
                            <svg class="w-12 h-12 mb-3 opacity-20" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <p class="text-sm">No resources available for this lesson.</p>
                        </div>
                    @endif
                </div>
            @elseif($activeTab === 'discussion')
                <div class="flex-1 flex flex-col p-6 overflow-y-auto">
                    <h3 class="font-bold text-zinc-900 dark:text-white mb-4">Lesson Discussion</h3>
                    @if ($currentLesson)
                        <livewire:components.learn.discussion :lesson="$currentLesson" :key="'discussion-' . $currentLesson->id" />
                    @endif
                </div>
            @endif
        </div>
    </aside>
</div>
