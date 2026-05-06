<div class="bg-zinc-50 dark:bg-zinc-950 min-h-screen pb-24">
    <!-- Header -->
    <div class="bg-white dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-800">
        <div class="container mx-auto px-6 py-12">
            <h1 class="text-4xl font-extrabold text-zinc-900 dark:text-white mb-4">Browse Courses</h1>
            <p class="text-zinc-500 dark:text-zinc-400 max-w-2xl">Find the perfect course to advance your career. Use the
                filters below to narrow down your search.</p>
        </div>
    </div>

    <div class="container mx-auto px-6 mt-12">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Sidebar Filters -->
            <aside class="w-full lg:w-64 space-y-8 flex-shrink-0">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-bold text-zinc-900 dark:text-white mb-3">Search</label>
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search courses..."
                            class="w-full pl-10 pr-4 py-3 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-transparent transition">
                        <svg class="w-5 h-5 text-zinc-400 absolute left-3 top-3.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Categories -->
                <div>
                    <label class="block text-sm font-bold text-zinc-900 dark:text-white mb-3">Category</label>
                    <select wire:model.live="category"
                        class="w-full py-3 px-4 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl focus:ring-2 focus:ring-indigo-600 appearance-none transition">
                        <option value="">All Categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Level -->
                <div>
                    <label class="block text-sm font-bold text-zinc-900 dark:text-white mb-3">Level</label>
                    <select wire:model.live="level"
                        class="w-full py-3 px-4 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl focus:ring-2 focus:ring-indigo-600 appearance-none transition">
                        <option value="">All Levels</option>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>
                </div>

                <!-- Sort -->
                <div>
                    <label class="block text-sm font-bold text-zinc-900 dark:text-white mb-3">Sort By</label>
                    <select wire:model.live="sort"
                        class="w-full py-3 px-4 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl focus:ring-2 focus:ring-indigo-600 appearance-none transition">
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
                    <p class="text-sm text-zinc-500">Showing <span
                            class="font-bold text-zinc-900 dark:text-white">{{ $courses->total() }}</span> results</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    @forelse($courses as $course)
                        <div
                            class="group flex flex-col bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-100 dark:border-zinc-800 overflow-hidden hover:shadow-2xl transition duration-300">
                            <div class="relative h-48 overflow-hidden">
                                @if ($course->thumbnail)
                                    <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                @else
                                    <div
                                        class="w-full h-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center">
                                        <svg class="w-12 h-12 text-zinc-300 dark:text-zinc-700" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                @endif
                                <div class="absolute top-4 left-4">
                                    <span
                                        class="px-3 py-1 bg-white/90 dark:bg-zinc-900/90 backdrop-blur-sm rounded-full text-[10px] font-bold text-indigo-600 uppercase tracking-widest shadow-sm">
                                        {{ $course->category->name }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-6 flex flex-col flex-1">
                                <h3
                                    class="text-lg font-extrabold text-zinc-900 dark:text-white mb-2 line-clamp-2 leading-snug">
                                    <a href="{{ route('courses.show', $course) }}"
                                        class="hover:text-indigo-600 transition">{{ $course->title }}</a>
                                </h3>
                                <p class="text-zinc-500 dark:text-zinc-400 text-xs mb-6 line-clamp-2 flex-1">
                                    {{ $course->description }}
                                </p>
                                <div class="flex items-center gap-1 mb-4">
                                    @php $rating = $course->averageRating(); @endphp
                                    @foreach ([1, 2, 3, 4, 5] as $star)
                                        <svg class="w-3.5 h-3.5 {{ $star <= $rating ? 'text-yellow-400' : 'text-zinc-300 dark:text-zinc-600' }}"
                                            fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                            </path>
                                        </svg>
                                    @endforeach
                                    <span class="text-xs font-bold text-zinc-500 ml-1">({{ $rating }})</span>
                                    <span class="text-[10px] text-zinc-400 ml-1">• {{ $course->reviews->count() }}
                                        reviews</span>
                                </div>
                                <div
                                    class="pt-4 border-t border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="w-8 h-8 bg-zinc-100 dark:bg-zinc-800 rounded-full flex items-center justify-center text-zinc-500 font-bold text-[10px]">
                                            {{ substr($course->instructor->name ?? 'U', 0, 1) }}
                                        </div>
                                        <span
                                            class="text-xs font-bold text-zinc-700 dark:text-zinc-300">{{ $course->instructor->name }}</span>
                                    </div>
                                    <div class="text-base font-black text-indigo-600">
                                        {{ $course->price > 0 ? '$' . number_format($course->price, 2) : 'Free' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-20 text-center">
                            <h3 class="text-xl font-bold text-zinc-900 dark:text-white">No Courses Found</h3>
                            <p class="text-zinc-500">Try adjusting your filters or search terms.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-12">
                    {{ $courses->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
