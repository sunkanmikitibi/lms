<div class="p-8">
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Course Approvals</h1>
            <p class="text-slate-500 mt-1">Review and approve new course submissions from instructors.</p>
        </div>
        <div class="flex items-center gap-2">
            @if (session()->has('success'))
                <div
                    class="px-4 py-2 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 text-sm font-medium rounded-lg">
                    {{ session('success') }}
                </div>
            @endif
            @if (session()->has('error'))
                <div
                    class="px-4 py-2 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 text-sm font-medium rounded-lg">
                    {{ session('error') }}
                </div>
            @endif
        </div>
    </div>

    <!-- Approvals List -->
    <div
        class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 dark:bg-zinc-950/50 border-b border-slate-200 dark:border-zinc-800">
                        <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-widest">Course</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-widest">Instructor
                        </th>
                        <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-widest">Price</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-widest">Submitted</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-widest text-right">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                    @forelse($pendingCourses as $course)
                        <tr class="hover:bg-slate-50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 overflow-hidden flex-shrink-0">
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
                                        <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $course->title }}
                                        </p>
                                        <p class="text-xs text-slate-500">{{ $course->level }} •
                                            {{ $course->category->name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="size-8 rounded-full bg-slate-100 dark:bg-zinc-800 flex items-center justify-center text-slate-600 dark:text-slate-400 font-bold text-[10px]">
                                        {{ $course->instructor->initials() }}
                                    </div>
                                    <span
                                        class="text-xs font-medium text-slate-700 dark:text-zinc-300">{{ $course->instructor->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-black text-slate-900 dark:text-white">
                                {{ $course->price > 0 ? '$' . number_format($course->price, 2) : 'Free' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ $course->updated_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button wire:click="approveCourse({{ $course->id }})"
                                    class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-xs font-bold rounded-xl hover:bg-emerald-700 transition-all active:scale-95">
                                    <span class="material-icons text-xs mr-1.5">check_circle</span>
                                    Approve
                                </button>
                                <button wire:click="rejectCourse({{ $course->id }})"
                                    class="inline-flex items-center px-4 py-2 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 text-xs font-bold rounded-xl hover:bg-rose-600 hover:text-white transition-all active:scale-95">
                                    <span class="material-icons text-xs mr-1.5">cancel</span>
                                    Reject
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <span class="material-icons text-slate-200 text-6xl mb-4">verified</span>
                                <p class="text-slate-500 font-medium">No courses pending approval.</p>
                                <p class="text-xs text-slate-400 mt-1">Great job! The queue is empty.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pendingCourses->hasPages())
            <div class="px-6 py-4 bg-slate-50 dark:bg-zinc-950/50 border-t border-slate-200 dark:border-zinc-800">
                {{ $pendingCourses->links() }}
            </div>
        @endif
    </div>
</div>
