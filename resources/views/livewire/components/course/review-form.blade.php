<div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 p-8">
    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-6">Leave a Review</h3>

    @if ($hasReviewed)
        <div
            class="bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 p-4 rounded-2xl font-bold flex items-center">
            <span class="material-icons mr-2">check_circle</span>
            {{ __('You have already reviewed this course. Thank you!') }}
        </div>
    @else
        <form wire:submit="submit" class="space-y-6">
            @if (session()->has('message'))
                <div class="px-4 py-2 bg-emerald-50 text-emerald-600 text-sm font-bold rounded-xl">
                    {{ session('message') }}
                </div>
            @endif

            <div class="space-y-3">
                <label class="block text-sm font-bold text-slate-700 dark:text-zinc-300">Rating</label>
                <div class="flex items-center gap-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="button" wire:click="$set('rating', {{ $i }})"
                            class="focus:outline-none transition-transform hover:scale-110">
                            <span
                                class="material-icons text-3xl {{ $i <= $rating ? 'text-amber-400' : 'text-slate-200 dark:text-zinc-800' }}">star</span>
                        </button>
                    @endfor
                </div>
                @error('rating')
                    <span class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700 dark:text-zinc-300">Share your experience</label>
                <textarea wire:model="comment" rows="4" placeholder="What did you think of the course content and the instructor?"
                    class="w-full px-5 py-4 bg-slate-50 dark:bg-zinc-950 border-transparent rounded-2xl focus:ring-2 focus:ring-indigo-600 focus:bg-white dark:focus:bg-zinc-900 transition-all text-sm"></textarea>
                @error('comment')
                    <span class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all active:scale-95">
                    Submit Review
                </button>
            </div>
        </form>
    @endif
</div>
