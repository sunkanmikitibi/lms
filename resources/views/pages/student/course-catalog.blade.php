<div class="p-8 pb-24">
    <div class="mb-12">
        <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Course Catalog</h1>
        <p class="text-slate-500 mt-1">Discover new skills and accelerate your learning journey.</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-12">
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-64 space-y-8 flex-shrink-0">
            <!-- Search -->
            <div>
                <label class="block text-sm font-bold text-slate-900 dark:text-white mb-3">Search</label>
                <div class="relative">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search courses..."
                        class="w-full pl-10 pr-4 py-3 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-transparent transition">
                    <span class="material-icons text-slate-400 absolute left-3 top-3.5 text-sm">search</span>
                </div>
            </div>

            <!-- Categories -->
            <div>
                <label class="block text-sm font-bold text-slate-900 dark:text-white mb-3">Category</label>
                <select wire:model.live="category"
                    class="w-full py-3 px-4 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl focus:ring-2 focus:ring-indigo-600 appearance-none transition">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Level -->
            <div>
                <label class="block text-sm font-bold text-slate-900 dark:text-white mb-3">Level</label>
                <select wire:model.live="level"
                    class="w-full py-3 px-4 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl focus:ring-2 focus:ring-indigo-600 appearance-none transition">
                    <option value="">All Levels</option>
                    <option value="beginner">Beginner</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                </select>
            </div>

            <!-- Sort -->
            <div>
                <label class="block text-sm font-bold text-slate-900 dark:text-white mb-3">Sort By</label>
                <select wire:model.live="sort"
                    class="w-full py-3 px-4 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl focus:ring-2 focus:ring-indigo-600 appearance-none transition">
                    <option value="latest">Latest</option>
                    <option value="oldest">Oldest</option>
                    <option value="price_low">Price: Low to High</option>
                    <option value="price_high">Price: High to Low</option>
                </select>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1">
            <div class="flex items-center justify-between mb-8">
                <p class="text-sm text-slate-500">Showing <span
                        class="font-bold text-slate-900 dark:text-white">{{ $courses->total() }}</span> available
                    courses</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                @forelse($courses as $course)
                    <div
                        class="group flex flex-col bg-white dark:bg-zinc-900 rounded-3xl border border-slate-100 dark:border-zinc-800 overflow-hidden hover:shadow-2xl transition duration-300">
                        <div class="relative h-48 overflow-hidden">
                            @if ($course->thumbnail)
                                <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            @else
                                <div
                                    class="w-full h-full bg-slate-100 dark:bg-zinc-800 flex items-center justify-center">
                                    <span class="material-icons text-slate-300 transform scale-150">school</span>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                <span
                                    class="px-3 py-1 bg-white/90 dark:bg-zinc-950/90 backdrop-blur-sm rounded-full text-[10px] font-bold text-indigo-600 uppercase tracking-widest shadow-sm">
                                    {{ $course->category->name }}
                                </span>
                            </div>
                            @if (in_array($course->id, $enrolledCourseIds))
                                <div class="absolute top-4 right-4">
                                    <span
                                        class="bg-emerald-500 text-white p-1.5 rounded-full shadow-lg flex items-center justify-center">
                                        <span class="material-icons text-xs">check</span>
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="p-6 flex flex-col flex-1">
                            <h3
                                class="text-lg font-extrabold text-slate-900 dark:text-white mb-2 line-clamp-2 leading-snug min-h-[3rem]">
                                <a href="{{ route('courses.show', $course) }}"
                                    class="hover:text-indigo-600 transition">{{ $course->title }}</a>
                            </h3>
                            <p class="text-slate-500 dark:text-zinc-400 text-xs mb-6 line-clamp-2 flex-1">
                                {{ $course->description }}
                            </p>
                            <div
                                class="pt-4 border-t border-slate-100 dark:border-zinc-800 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-8 h-8 bg-indigo-50 dark:bg-zinc-800 rounded-full flex items-center justify-center text-indigo-600 font-bold text-[10px]">
                                        {{ substr($course->instructor->name ?? 'U', 0, 1) }}
                                    </div>
                                    <span
                                        class="text-xs font-bold text-slate-700 dark:text-zinc-300">{{ $course->instructor->name }}</span>
                                </div>
                                <div class="text-base font-black text-indigo-600">
                                    @if (in_array($course->id, $enrolledCourseIds))
                                        <span class="text-emerald-500 text-xs uppercase">{{ __('Enrolled') }}</span>
                                    @else
                                        {{ $course->price > 0 ? '$' . number_format($course->price, 2) : 'Free' }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <span class="material-icons text-slate-300 text-5xl mb-4">search_off</span>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white">No Courses Found</h3>
                        <p class="text-slate-500">Try adjusting your filters or search terms.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $courses->links() }}
            </div>
        </div>
    </div>
</div>
