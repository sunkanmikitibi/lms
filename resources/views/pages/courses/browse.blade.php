<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-12">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white sm:text-4xl">Explore Courses</h1>
                <p class="mt-2 text-lg text-gray-600 dark:text-gray-400">Discover your next favorite skill to master.</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
                <div class="relative">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search courses..."
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm pl-10">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <select wire:model.live="categoryId"
                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($courses as $course)
                <div
                    class="flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition-all hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900 h-full">
                    <div class="relative h-48 w-full overflow-hidden">
                        @if ($course->thumbnail)
                            <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}"
                                class="h-full w-full object-cover">
                        @else
                            <div
                                class="flex h-full w-full items-center justify-center bg-gray-100 text-gray-400 dark:bg-zinc-800">
                                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4">
                            <span
                                class="inline-flex items-center rounded-full bg-indigo-600/90 px-2.5 py-0.5 text-xs font-medium text-white shadow-sm backdrop-blur-sm">
                                {{ $course->category->name ?? 'Uncategorized' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-indigo-600">{{ ucfirst($course->level) }}</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">
                                {{ $course->price > 0 ? '$' . number_format($course->price, 2) : 'Free' }}
                            </p>
                        </div>
                        <h3 class="mt-3 text-xl font-bold text-gray-900 dark:text-white">
                            <a href="{{ route('courses.show', $course) }}" wire:navigate>{{ $course->title }}</a>
                        </h3>
                        <p class="mt-3 line-clamp-3 text-sm text-gray-600 dark:text-gray-400">
                            {{ $course->description }}
                        </p>
                        <div
                            class="mt-auto pt-6 border-t border-gray-100 dark:border-zinc-800 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div
                                    class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center dark:bg-indigo-900/30">
                                    <span
                                        class="text-xs font-bold text-indigo-600 dark:text-indigo-400">{{ substr($course->instructor->name ?? 'U', 0, 1) }}</span>
                                </div>
                                <span
                                    class="text-sm text-gray-700 dark:text-gray-300 leading-none">{{ $course->instructor->name }}</span>
                            </div>
                            <span class="text-xs text-gray-500">{{ $course->sections_count }} lessons</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-24 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No courses found matching your
                        criteria</h3>
                    <p class="mt-1 text-sm text-gray-500">Try adjusting your search or category filter.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $courses->links() }}
        </div>
    </div>
</div>
