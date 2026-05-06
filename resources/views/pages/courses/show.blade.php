<div class="bg-white dark:bg-zinc-900">
    <!-- Course Header -->
    <div class="bg-gray-900 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <nav class="flex mb-4 text-sm font-medium text-indigo-400 uppercase tracking-wider">
                        <a href="{{ route('courses.index') }}" wire:navigate class="hover:text-indigo-300">Courses</a>
                        <span class="mx-2 text-zinc-600">/</span>
                        <span>{{ $course->category->name }}</span>
                    </nav>
                    <h1 class="text-3xl font-bold text-white sm:text-5xl leading-tight">
                        {{ $course->title }}
                    </h1>

                    <div class="mt-4 flex items-center gap-4">
                        <div class="flex items-center gap-1">
                            @php $avgRating = $course->averageRating(); @endphp
                            @for ($i = 1; $i <= 5; $i++)
                                <span
                                    class="material-icons text-sm {{ $i <= $avgRating ? 'text-amber-400' : 'text-zinc-700' }}">star</span>
                            @endfor
                            <span class="text-sm font-bold text-white ml-1">{{ $avgRating }}</span>
                        </div>
                        <span class="text-sm text-zinc-500">•</span>
                        <span class="text-sm text-zinc-400">{{ $course->reviews->count() }} reviews</span>
                    </div>

                    <p class="mt-4 text-xl text-zinc-400 leading-relaxed">
                        {{ Str::limit($course->description, 160) }}
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-6">
                        <div class="flex items-center gap-3">
                            <div
                                class="h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold">
                                {{ substr($course->instructor->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-zinc-400 leading-none">Created by</p>
                                <p class="text-base text-white font-medium">{{ $course->instructor->name }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-zinc-400 border-l border-zinc-800 pl-6">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Last updated {{ $course->updated_at->format('M Y') }}
                        </div>
                    </div>
                </div>
                <!-- Enrollment Card (Sticky-ready) -->
                <div
                    class="bg-white dark:bg-zinc-800 rounded-2xl shadow-2xl overflow-hidden border border-zinc-200 dark:border-zinc-700">
                    @if ($course->thumbnail)
                        <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}"
                            class="w-full aspect-video object-cover">
                    @else
                        <div
                            class="w-full aspect-video flex items-center justify-center bg-gray-100 text-gray-400 dark:bg-zinc-800">
                            <svg class="h-20 w-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 12.a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    @endif
                    <div class="p-8">
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-3xl font-bold text-zinc-900 dark:text-white">
                                {{ $course->price > 0 ? '₦' . number_format($course->price) : 'Free' }}
                            </span>
                        </div>
                        <button wire:click="enroll"
                            class="w-full bg-indigo-600 text-white font-bold py-4 px-6 rounded-xl hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-600/20">
                            {{ $isEnrolled ? 'Go to Course' : 'Enroll Now' }}
                        </button>
                        <p class="text-center text-xs text-zinc-500 mt-4">Full Lifetime Access • Access on mobile and TV
                        </p>
                        @auth
                            @if ($isEnrolled && auth()->id() !== $course->instructor_id)
                                <button wire:click="messageInstructor"
                                    class="w-full mt-4 bg-white dark:bg-zinc-800 text-indigo-600 border border-indigo-600 font-bold py-3 px-6 rounded-xl hover:bg-indigo-50 dark:hover:bg-zinc-700 transition-colors">
                                    Message Instructor
                                </button>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Content Details -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-12">
                <!-- Description -->
                <section>
                    <h2 class="text-2xl font-bold text-zinc-900 dark:text-white mb-6">Course Description</h2>
                    <div class="prose prose-zinc dark:prose-invert max-w-none">
                        {!! nl2br(e($course->description)) !!}
                    </div>
                </section>

                <!-- Curriculum -->
                <section>
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-zinc-900 dark:text-white">Curriculum</h2>
                        <span class="text-sm text-zinc-500">{{ $course->sections->count() }} sections •
                            {{ $course->sections->sum(function ($s) {return $s->lessons->count();}) }} lessons</span>
                    </div>
                    <div
                        class="border border-zinc-200 dark:border-zinc-700 rounded-2xl overflow-hidden divide-y divide-zinc-200 dark:divide-zinc-700">
                        @foreach ($course->sections as $section)
                            <div class="bg-gray-50 dark:bg-zinc-800/50">
                                <div
                                    class="px-6 py-4 font-bold text-zinc-900 dark:text-white flex items-center justify-between">
                                    <span>{{ $section->title }}</span>
                                    <span
                                        class="text-xs font-medium text-zinc-500 uppercase">{{ $section->lessons->count() }}
                                        Lessons</span>
                                </div>
                                <div class="bg-white dark:bg-zinc-900 divide-y divide-zinc-100 dark:divide-zinc-800">
                                    @foreach ($section->lessons as $lesson)
                                        <div class="px-6 py-4 flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <svg class="h-4 w-4 text-zinc-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M21 12.a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span
                                                    class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $lesson->title }}</span>
                                            </div>
                                            @if ($lesson->is_preview)
                                                <span class="text-xs font-bold text-indigo-600 uppercase">Preview</span>
                                            @else
                                                <svg class="h-4 w-4 text-zinc-300" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                </svg>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- Reviews -->
                <livewire:components.course-reviews :course="$course" />

                <!-- Discussion / Q&A -->
                <livewire:components.course-discussion :course="$course" />
            </div>

            <!-- Sidebar Info -->
            <div class="space-y-8">
                <div class="bg-gray-50 dark:bg-zinc-800/30 p-8 rounded-2xl border border-zinc-100 dark:border-zinc-800">
                    <h3 class="font-bold text-zinc-900 dark:text-white mb-6 uppercase text-xs tracking-widest">Course
                        Features</h3>
                    <ul class="space-y-4">
                        <li class="flex items-center gap-3 text-sm text-zinc-600 dark:text-zinc-400">
                            <svg class="h-5 w-5 text-indigo-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Level: {{ ucfirst($course->level) }}
                        </li>
                        <li class="flex items-center gap-3 text-sm text-zinc-600 dark:text-zinc-400">
                            <svg class="h-5 w-5 text-indigo-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Duration:
                            {{ $course->sections->sum(function ($s) {return $s->lessons->sum('duration');}) }} mins
                            total
                        </li>
                        <li class="flex items-center gap-3 text-sm text-zinc-600 dark:text-zinc-400">
                            <svg class="h-5 w-5 text-indigo-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Lifetime access
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
