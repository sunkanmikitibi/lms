<div class="flex flex-col gap-8">
    <!-- Header & Quick Stats -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ __('Instructor Dashboard') }}</h1>
            <p class="text-slate-500 mt-1">{{ __('Manage your content and track your students\' growth.') }}</p>
        </div>
        <a href="{{ route('instructor.courses.create') }}"
            class="inline-flex items-center px-6 py-3 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-all shadow-lg shadow-indigo-600/20 active:scale-95">
            <span class="material-icons text-sm mr-2">add</span>
            {{ __('Create New Course') }}
        </a>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm">
            <div class="flex items-center gap-4">
                <div
                    class="w-12 h-12 bg-blue-50 dark:bg-blue-900/20 rounded-2xl flex items-center justify-center text-blue-600 dark:text-blue-400">
                    <span class="material-icons">menu_book</span>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ __('Total Courses') }}</p>
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $stats['total_courses'] }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm">
            <div class="flex items-center gap-4">
                <div
                    class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/20 rounded-2xl flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                    <span class="material-icons">group</span>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ __('Total Students') }}</p>
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white mt-1">
                        {{ number_format($stats['total_students']) }}</h3>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm">
            <div class="flex items-center gap-4">
                <div
                    class="w-12 h-12 bg-emerald-50 dark:bg-emerald-900/20 rounded-2xl flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                    <span class="material-icons">payments</span>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ __('Est. Revenue') }}</p>
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white mt-1">
                        ${{ number_format($stats['total_revenue'], 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Courses Table -->
    <div
        class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-zinc-800/50 border-b border-slate-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">
                            {{ __('Course') }}</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">
                            {{ __('Status') }}</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">
                            {{ __('Enrolled') }}</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">
                            {{ __('Price') }}</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">
                            {{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                    @forelse($courses as $course)
                        <tr class="group hover:bg-slate-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-14 h-14 rounded-2xl bg-indigo-50 dark:bg-indigo-900/20 overflow-hidden flex-shrink-0">
                                        @if ($course->thumbnail)
                                            <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}"
                                                class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-indigo-400">
                                                <span class="material-icons">image</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h4
                                            class="font-bold text-slate-900 dark:text-white group-hover:text-indigo-600 transition-colors">
                                            {{ $course->title }}</h4>
                                        <p class="text-xs text-slate-500 mt-0.5">
                                            {{ $course->created_at->format('M d, Y') }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                @if ($course->status === \App\Models\Course::STATUS_PUBLISHED)
                                    <span
                                        class="inline-flex items-center px-3 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-[10px] font-bold rounded-full uppercase tracking-widest">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2"></span>
                                        {{ __('Published') }}
                                    </span>
                                @elseif($course->status === \App\Models\Course::STATUS_PENDING)
                                    <span
                                        class="inline-flex items-center px-3 py-1 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 text-[10px] font-bold rounded-full uppercase tracking-widest">
                                        <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full animate-pulse mr-2"></span>
                                        {{ __('Pending Review') }}
                                    </span>
                                @elseif($course->status === \App\Models\Course::STATUS_REJECTED)
                                    <span
                                        class="inline-flex items-center px-3 py-1 bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400 text-[10px] font-bold rounded-full uppercase tracking-widest">
                                        <span class="w-1.5 h-1.5 bg-rose-500 rounded-full mr-2"></span>
                                        {{ __('Rejected') }}
                                    </span>
                                @elseif($course->status === \App\Models\Course::STATUS_DRAFT)
                                    <span
                                        class="inline-flex items-center px-3 py-1 bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 text-[10px] font-bold rounded-full uppercase tracking-widest">
                                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full mr-2"></span>
                                        {{ __('Draft') }}
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-3 py-1 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-[10px] font-bold rounded-full uppercase tracking-widest">
                                        <span class="w-1.5 h-1.5 bg-slate-400 rounded-full mr-2"></span>
                                        {{ ucfirst($course->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-8 py-6 text-sm font-bold text-slate-700 dark:text-slate-300">
                                {{ number_format($course->enrollments_count) }}
                            </td>
                            <td class="px-8 py-6 text-sm font-black text-slate-900 dark:text-white">
                                {{ $course->price > 0 ? '$' . number_format($course->price, 2) : 'Free' }}
                            </td>
                            <td class="px-8 py-6 text-right space-x-2">
                                @if (in_array($course->status, [\App\Models\Course::STATUS_DRAFT, \App\Models\Course::STATUS_REJECTED]))
                                    <button wire:click="submitForReview({{ $course->id }})"
                                        class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-xs font-bold rounded-xl hover:bg-emerald-700 transition-all active:scale-95">
                                        <span class="material-icons text-xs mr-1.5">send</span>
                                        {{ __('Submit Review') }}
                                    </button>
                                @endif
                                <a href="{{ route('instructor.courses.curriculum', $course) }}"
                                    class="inline-flex items-center px-4 py-2 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-xs font-bold rounded-xl hover:bg-indigo-600 hover:text-white transition-all active:scale-95"
                                    wire:navigate>
                                    <span class="material-icons text-xs mr-1.5">view_stream</span>
                                    {{ __('Curriculum') }}
                                </a>
                                <a href="{{ route('instructor.courses.edit', $course) }}"
                                    class="inline-flex items-center px-4 py-2 bg-slate-100 dark:bg-zinc-800 text-slate-600 dark:text-slate-400 text-xs font-bold rounded-xl hover:bg-slate-200 dark:hover:bg-zinc-700 transition-all active:scale-95"
                                    wire:navigate>
                                    <span class="material-icons text-xs mr-1.5">edit</span>
                                    {{ __('Edit') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <div class="max-w-xs mx-auto">
                                    <div
                                        class="w-16 h-16 bg-slate-50 dark:bg-zinc-800 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                                        <span class="material-icons text-3xl">add_to_photos</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                        {{ __('No courses yet') }}</h3>
                                    <p class="text-slate-500 text-sm mt-2 mb-6">
                                        {{ __('Start your journey as an instructor by creating your first course today.') }}
                                    </p>
                                    <a href="{{ route('instructor.courses.create') }}"
                                        class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-600/20 active:scale-95 transition-all">
                                        {{ __('Create Course') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
