<div class="p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900 dark:text-white">My Learning</h1>
        <p class="text-slate-500 mt-1">Track your progress and continue your learning journey.</p>
    </div>

    <div class="mb-8 flex flex-wrap gap-4">
        <button
            class="px-6 py-2 bg-indigo-600 text-white rounded-full text-sm font-bold shadow-md shadow-indigo-600/20">All
            Courses</button>
        <button
            class="px-6 py-2 bg-white dark:bg-zinc-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-zinc-800 rounded-full text-sm font-bold hover:bg-slate-50 transition-colors">In
            Progress</button>
        <button
            class="px-6 py-2 bg-white dark:bg-zinc-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-zinc-800 rounded-full text-sm font-bold hover:bg-slate-50 transition-colors">Completed</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($enrollments as $course)
            <div
                class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 overflow-hidden group shadow-sm hover:shadow-md transition-all">
                <div class="relative h-48 overflow-hidden">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        src="{{ $course->thumbnail_url ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800' }}"
                        alt="{{ $course->title }}" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    @if ($course->is_completed)
                        <div class="absolute top-4 right-4 bg-green-500 text-white p-2 rounded-full shadow-lg">
                            <span class="material-icons text-sm">check</span>
                        </div>
                    @endif
                    <span
                        class="absolute bottom-4 left-4 bg-indigo-600/90 backdrop-blur-md text-white text-xs px-3 py-1 rounded-lg uppercase tracking-wider font-bold">
                        {{ $course->category?->name ?? 'General' }}
                    </span>
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <img class="w-6 h-6 rounded-full"
                            src="https://ui-avatars.com/api/?name={{ urlencode($course->instructor?->name ?? 'Instructor') }}&background=E0E7FF&color=4338CA"
                            alt="Instructor" />
                        <span class="text-xs text-slate-500">{{ $course->instructor?->name ?? 'Instructor' }}</span>
                    </div>
                    <h4 class="font-bold text-xl mb-4 dark:text-white leading-tight min-h-[3rem] line-clamp-2">
                        {{ $course->title }}</h4>

                    <div class="space-y-3">
                        <div class="flex justify-between text-xs font-bold">
                            <span class="text-slate-400 uppercase tracking-wider">Progress</span>
                            <span class="text-indigo-600">{{ $course->progress_percentage }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 dark:bg-zinc-800 h-2.5 rounded-full overflow-hidden">
                            <div class="bg-indigo-600 h-full rounded-full transition-all duration-700"
                                style="width: {{ $course->progress_percentage }}%"></div>
                        </div>
                    </div>

                    <div class="mt-8 flex gap-3">
                        <a href="{{ route('learn.course', $course) }}"
                            class="flex-1 bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition-all flex items-center justify-center gap-2 shadow-lg shadow-indigo-600/20">
                            <span class="material-icons text-sm">play_arrow</span>
                            {{ $course->progress_percentage > 0 ? 'Continue' : 'Start' }}
                        </a>
                        <button
                            class="w-12 h-12 flex items-center justify-center bg-slate-50 dark:bg-zinc-800 text-slate-400 rounded-xl hover:text-indigo-600 transition-colors">
                            <span class="material-icons">more_vert</span>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div
                class="col-span-full py-20 text-center bg-white dark:bg-zinc-900 rounded-2xl border border-dashed border-slate-200 dark:border-zinc-800">
                <div
                    class="w-20 h-20 bg-indigo-50 dark:bg-indigo-900/30 rounded-full flex items-center justify-center mx-auto mb-6 text-indigo-600">
                    <span class="material-icons text-4xl">history_edu</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">No courses yet</h3>
                <p class="text-slate-500 mb-8">You haven't enrolled in any courses. Start your learning journey
                    today!</p>
                <a href="{{ route('courses.index') }}"
                    class="px-8 py-3 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all">
                    Browse Courses
                </a>
            </div>
        @endforelse
    </div>
</div>
