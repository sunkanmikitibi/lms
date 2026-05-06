<?php

use Livewire\Attributes\Layout;
use App\Models\Course;

new #[Layout('components.layouts.guest')] class extends Component {
    public function with()
    {
        return [
            'courses' => Course::where('status', 'published')->orderByDesc('created_at')->get(),
        ];
    }
};
?>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-zinc-900 dark:text-white sm:text-5xl sm:tracking-tight lg:text-6xl">
                Master New Skills
            </h1>
            <p class="max-w-xl mx-auto mt-5 text-xl text-zinc-500">
                Explore our collection of high-quality courses and take your career to the next level.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
            @forelse($courses as $course)
                <div
                    class="group relative bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-xl overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="aspect-w-16 aspect-h-9 bg-zinc-200 dark:bg-zinc-700 overflow-hidden">
                        @if ($course->thumbnail)
                            <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}"
                                class="object-cover object-center w-full h-[200px]">
                        @else
                            <div class="w-full h-[200px] flex items-center justify-center text-zinc-400">
                                <flux:icon name="photo" class="w-12 h-12" />
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-indigo-600 dark:text-indigo-400">
                                {{ $course->category->name ?? 'Uncategorized' }}
                            </span>
                            <span class="text-lg font-bold text-zinc-900 dark:text-white">
                                {{ $course->price > 0 ? '$' . number_format($course->price, 2) : 'Free' }}
                            </span>
                        </div>
                        <h3
                            class="mt-2 text-xl font-semibold text-zinc-900 dark:text-white group-hover:text-indigo-600 transition-colors">
                            <a href="#">
                                <span class="absolute inset-0"></span>
                                {{ $course->title }}
                            </a>
                        </h3>
                        <p class="mt-2 text-sm text-zinc-500 line-clamp-3">
                            {{ Str::limit($course->description, 100) }}
                        </p>
                        <div class="mt-4 flex items-center gap-4 text-sm text-zinc-500">
                            <div class="flex items-center gap-1">
                                <flux:icon name="book-open" size="xs" />
                                <span>{{ $course->sections->count() }} Sections</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <flux:icon name="users" size="xs" />
                                <span>{{ $course->user->name }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <flux:icon name="academic-cap" class="mx-auto h-12 w-12 text-zinc-400" />
                    <h3 class="mt-2 text-sm font-medium text-zinc-900 dark:text-white">No courses yet</h3>
                    <p class="mt-1 text-sm text-zinc-500">Check back soon for new content!</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
