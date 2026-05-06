<div class="p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Welcome back, {{ $user->name }}! 👋</h1>
        <p class="text-slate-500 mt-1">You've completed {{ $activeCourses->first()?->progress_percentage ?? 0 }}% of
            your current goal. Keep it up!</p>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-slate-200 dark:border-zinc-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center">
                    <span class="material-icons text-indigo-600">menu_book</span>
                </div>
            </div>
            <p class="text-slate-500 text-sm">Active Courses</p>
            <h3 class="text-2xl font-bold mt-1">{{ $stats['active_courses'] }}</h3>
        </div>
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-slate-200 dark:border-zinc-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-purple-50 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                    <span class="material-icons text-purple-500">task_alt</span>
                </div>
            </div>
            <p class="text-slate-500 text-sm">Completed Courses</p>
            <h3 class="text-2xl font-bold mt-1">{{ $stats['completed_courses'] }}</h3>
        </div>
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-slate-200 dark:border-zinc-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-amber-50 dark:bg-amber-900/30 rounded-lg flex items-center justify-center">
                    <span class="material-icons text-amber-500">stars</span>
                </div>
            </div>
            <p class="text-slate-500 text-sm">Total Points</p>
            <h3 class="text-2xl font-bold mt-1 text-amber-600">{{ $stats['total_points'] }}</h3>
        </div>
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl border border-slate-200 dark:border-zinc-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-rose-50 dark:bg-rose-900/30 rounded-lg flex items-center justify-center">
                    <span class="material-icons text-rose-500">schedule</span>
                </div>
            </div>
            <p class="text-slate-500 text-sm">Study Hours</p>
            <h3 class="text-2xl font-bold mt-1">{{ $stats['study_hours'] }}h</h3>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Continue Learning -->
        <div class="lg:col-span-2 space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Continue Learning</h2>
                <a class="text-indigo-600 text-sm font-semibold hover:underline"
                    href="{{ route('student.my-courses') }}">View All</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($activeCourses as $course)
                    <div
                        class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 overflow-hidden group shadow-sm hover:shadow-md transition-all">
                        <div class="relative h-40 overflow-hidden">
                            <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                src="{{ $course->thumbnail_url ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800' }}"
                                alt="{{ $course->title }}" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            <span
                                class="absolute bottom-3 left-3 bg-white/20 backdrop-blur-md text-white text-xs px-2 py-1 rounded-lg uppercase tracking-wider font-bold">
                                {{ $course->category?->name ?? 'General' }}
                            </span>
                        </div>
                        <div class="p-5">
                            <h4 class="font-bold text-lg mb-1 dark:text-white">{{ $course->title }}</h4>
                            <div class="mt-4 space-y-2">
                                <div class="flex justify-between text-xs font-semibold">
                                    <span class="text-slate-500">Progress</span>
                                    <span class="text-indigo-600">{{ $course->progress_percentage }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 dark:bg-zinc-800 h-2 rounded-full overflow-hidden">
                                    <div class="bg-indigo-600 h-full rounded-full transition-all duration-500"
                                        style="width: {{ $course->progress_percentage }}%"></div>
                                </div>
                            </div>
                            <a href="{{ route('learn.course', $course) }}"
                                class="w-full mt-6 bg-indigo-600 text-white py-2.5 rounded-xl font-semibold hover:bg-indigo-700 transition-colors flex items-center justify-center gap-2">
                                <span class="material-icons text-sm">play_arrow</span>
                                Resume Learning
                            </a>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full py-12 text-center bg-white dark:bg-zinc-900 rounded-2xl border border-dashed border-slate-200 dark:border-zinc-800">
                        <span class="material-icons text-slate-300 text-4xl mb-4">school</span>
                        <p class="text-slate-500">You haven't enrolled in any courses yet.</p>
                        <a href="{{ route('student.courses') }}"
                            class="inline-block mt-4 text-indigo-600 font-bold hover:underline">Browse Courses</a>
                    </div>
                @endforelse
            </div>

            @if (count($certificates) > 0)
                <div
                    class="mt-12 bg-indigo-50/50 dark:bg-indigo-950/10 p-8 rounded-3xl border border-indigo-100 dark:border-indigo-900/30">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <flux:icon name="academic-cap" class="size-6 text-indigo-600" />
                            Professional Certificates
                        </h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach ($certificates as $cert)
                            <div
                                class="p-6 bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm flex flex-col justify-between hover:border-indigo-300 dark:hover:border-indigo-700 transition-all group hover:shadow-xl hover:shadow-indigo-500/10">
                                <div class="flex items-start justify-between mb-4">
                                    <div
                                        class="size-12 rounded-xl bg-indigo-50 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-all duration-300">
                                        <flux:icon name="academic-cap" class="size-7" />
                                    </div>
                                    <span
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-400 bg-slate-50 dark:bg-zinc-800 px-2 py-1 rounded-md">ID:
                                        {{ substr($cert->certificate_number, -8) }}</span>
                                </div>
                                <h4 class="text-lg font-black text-slate-900 dark:text-white leading-tight mb-6">
                                    {{ $cert->course->title }}</h4>
                                <div class="flex items-center justify-between">
                                    <p class="text-xs text-slate-500 font-bold uppercase tracking-wide">Issued
                                        {{ $cert->issued_at->format('M Y') }}</p>
                                    <a href="{{ route('certificates.show', $cert->certificate_number) }}"
                                        target="_blank"
                                        class="flex items-center gap-2 text-indigo-600 dark:text-indigo-400 font-black text-sm hover:underline group-hover:translate-x-1 transition-all">
                                        <span>View & Download</span>
                                        <flux:icon name="arrow-right" class="size-4" />
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            @if (count($recentBadges) > 0)
                <div class="mt-12">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <flux:icon name="sparkles" class="size-6 text-amber-500" />
                            Recent Achievements
                        </h3>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        @foreach ($recentBadges as $badge)
                            <div
                                class="p-4 bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm text-center group hover:border-amber-300 transition-all">
                                <div
                                    class="size-12 mx-auto rounded-full bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 mb-3 group-hover:scale-110 transition-transform">
                                    <flux:icon name="{{ $badge->icon ?? 'star' }}" class="size-6" />
                                </div>
                                <h4 class="text-xs font-bold text-slate-900 dark:text-white">{{ $badge->name }}</h4>
                                <p class="text-[10px] text-slate-500 mt-1">
                                    {{ $badge->pivot->earned_at->diffForHumans() }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar / Deadlines -->
        <div class="space-y-6">
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">Upcoming</h2>
            <div
                class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 divide-y divide-slate-100 dark:divide-zinc-800 overflow-hidden shadow-sm">
                <div
                    class="p-4 flex items-start gap-4 hover:bg-slate-50 dark:hover:bg-zinc-800/50 transition-colors cursor-pointer">
                    <div
                        class="w-12 h-12 bg-rose-50 dark:bg-rose-900/20 rounded-xl flex flex-col items-center justify-center text-rose-600">
                        <span class="text-[10px] font-bold uppercase">Oct</span>
                        <span class="text-lg font-bold leading-tight">24</span>
                    </div>
                    <div>
                        <h5 class="font-bold text-sm dark:text-white">Quiz: Foundations</h5>
                        <p class="text-xs text-slate-500 mt-0.5">Assessment Due</p>
                    </div>
                </div>
            </div>

            @if (count($quizResults) > 0)
                <div
                    class="bg-white dark:bg-zinc-900 p-6 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm">
                    <h4 class="font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                        <flux:icon name="presentation-chart-line" class="size-5 text-indigo-600" />
                        Assessments
                    </h4>
                    <div class="space-y-5">
                        @foreach ($quizResults as $result)
                            <div class="flex items-center justify-between group">
                                <div class="flex-1 min-w-0">
                                    <p
                                        class="text-xs font-bold text-slate-900 dark:text-white truncate group-hover:text-indigo-600 transition-colors">
                                        {{ $result->quiz->lesson->title }}</p>
                                    <p class="text-[10px] text-slate-500 font-medium uppercase">
                                        {{ $result->created_at->diffForHumans() }}</p>
                                </div>
                                <div class="text-right ml-4">
                                    <span
                                        class="text-sm font-black {{ $result->passed ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ round($result->score) }}%
                                    </span>
                                    <div
                                        class="w-10 bg-slate-100 dark:bg-zinc-800 h-1 rounded-full mt-1 overflow-hidden">
                                        <div class="h-full {{ $result->passed ? 'bg-emerald-500' : 'bg-rose-500' }}"
                                            style="width: {{ $result->score }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div
                class="bg-white dark:bg-zinc-900 p-6 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-bold text-slate-900 dark:text-white">{{ __('My Subscription') }}</h4>
                    <span class="material-icons text-indigo-600">verified</span>
                </div>

                @if ($currentSubscription)
                    <div class="flex items-center gap-4 mb-4">
                        <div
                            class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center text-indigo-600">
                            <span class="material-icons">card_membership</span>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 uppercase font-black tracking-widest">
                                {{ $currentSubscription->plan->name }}</p>
                            <p class="text-sm font-bold dark:text-white">{{ __('Active until') }}
                                {{ $currentSubscription->ends_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('pricing') }}"
                        class="w-full inline-block text-center border-2 border-slate-100 dark:border-zinc-800 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-50 dark:hover:bg-zinc-800 transition-colors">
                        {{ __('Manage Plan') }}
                    </a>
                @else
                    <div class="mb-4">
                        <p class="text-sm text-slate-500">
                            {{ __('No active subscription. Unlock all courses today!') }}</p>
                    </div>
                    <a href="{{ route('pricing') }}"
                        class="w-full inline-block text-center bg-indigo-600 text-white py-2.5 rounded-xl text-sm font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/20">
                        {{ __('Upgrade to Pro') }}
                    </a>
                @endif
            </div>

            <div class="bg-indigo-600 p-6 rounded-2xl text-white shadow-xl shadow-indigo-600/20">
                <h4 class="font-bold mb-2">Pro Tips</h4>
                <p class="text-sm text-indigo-100 mb-6 opacity-80">Students who study at least 30 minutes a day are
                    4x more likely to finish their courses!</p>
                <a href="{{ route('student.courses') }}"
                    class="w-full inline-block text-center bg-white text-indigo-600 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-50 transition-colors">
                    Explore New Skills
                </a>
            </div>
        </div>
    </div>
</div>
