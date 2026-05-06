<div class="mt-12 border-t border-zinc-200 dark:border-zinc-800 pt-8" id="reviews">
    <h3 class="text-2xl font-bold text-zinc-900 dark:text-white mb-6">Student Reviews</h3>

    <!-- Review Stats -->
    <div class="flex items-center gap-4 mb-8">
        <div class="flex items-center gap-1">
            <span class="text-3xl font-bold text-zinc-900 dark:text-white">{{ $course->averageRating() }}</span>
            <div class="flex text-yellow-400">
                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= round($course->averageRating()))
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                            <path
                                d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                        </svg>
                    @else
                        <svg class="w-6 h-6 text-zinc-300 dark:text-zinc-600 fill-current" viewBox="0 0 24 24">
                            <path
                                d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                        </svg>
                    @endif
                @endfor
            </div>
        </div>
        <span class="text-zinc-500 dark:text-zinc-400">({{ $course->reviews()->count() }} reviews)</span>
    </div>

    <!-- Review Form -->
    @if ($canReview)
        <div class="bg-zinc-50 dark:bg-zinc-800/50 rounded-xl p-6 mb-8 border border-zinc-200 dark:border-zinc-700">
            @if ($hasReviewed && !$isEditing)
                <div class="flex justify-between items-start">
                    <div>
                        <h4 class="font-bold text-zinc-900 dark:text-white mb-2">Your Review</h4>
                        <div class="flex text-yellow-400 mb-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $rating ? 'fill-current' : 'text-zinc-300 dark:text-zinc-600' }}"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                                </svg>
                            @endfor
                        </div>
                        <p class="text-zinc-600 dark:text-zinc-300">{{ $comment }}</p>
                    </div>
                    <button wire:click="edit" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">Edit
                        Review</button>
                </div>
            @else
                <h4 class="font-bold text-zinc-100 dark:text-white mb-4">
                    {{ $hasReviewed ? 'Edit your review' : 'Write a review' }}</h4>
                <form wire:submit.prevent="submit">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">Rating</label>
                        <div class="flex gap-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" wire:click="$set('rating', {{ $i }})"
                                    class="focus:outline-none transition-transform hover:scale-110">
                                    <svg class="w-8 h-8 {{ $i <= $rating ? 'text-yellow-400 fill-current' : 'text-zinc-300 dark:text-zinc-600' }}"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                                    </svg>
                                </button>
                            @endfor
                        </div>
                        @error('rating')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">Comment</label>
                        <textarea wire:model="comment" rows="4"
                            class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Share your experience with this course..."></textarea>
                        @error('comment')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                            {{ $hasReviewed ? 'Update Review' : 'Submit Review' }}
                        </button>
                        @if ($hasReviewed)
                            <button type="button" wire:click="cancelEdit"
                                class="text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white">Cancel</button>
                        @endif
                    </div>
                </form>
            @endif
        </div>
    @endif

    <!-- Reviews List -->
    <div class="space-y-6">
        @forelse($reviews as $review)
            <div
                class="flex gap-4 p-6 bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
                <div class="flex-shrink-0">
                    <div
                        class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-700 dark:text-indigo-400 font-bold">
                        {{ $review->user->initials() }}
                    </div>
                </div>
                <div class="flex-grow">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h5 class="font-bold text-zinc-900 dark:text-white">{{ $review->user->name }}</h5>
                            <span
                                class="text-xs text-zinc-500 dark:text-zinc-400">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="flex text-yellow-400">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'fill-current' : 'text-zinc-300 dark:text-zinc-600' }}"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                                </svg>
                            @endfor
                        </div>
                    </div>
                    <p class="text-zinc-600 dark:text-zinc-300">{{ $review->comment }}</p>
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-zinc-500 dark:text-zinc-400">
                No reviews yet. Be the first to review this course!
            </div>
        @endforelse

        {{ $reviews->links() }}
    </div>
</div>
