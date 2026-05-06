<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">Discussion</h2>
            <p class="text-sm text-slate-500">Ask questions and get help from the instructor and community.</p>
        </div>
        @auth
            <button wire:click="toggleNewPostForm"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition-all active:scale-95">
                <span class="material-icons text-sm mr-1.5">add</span>
                Ask a Question
            </button>
        @endauth
    </div>

    {{-- Flash --}}
    @if (session()->has('discussion_success'))
        <div
            class="px-4 py-3 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-sm font-medium rounded-xl">
            {{ session('discussion_success') }}
        </div>
    @endif

    {{-- New Post Form --}}
    @if ($showNewPostForm)
        <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 p-6 space-y-4">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Ask a Question</h3>
            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-zinc-300 mb-1">Title</label>
                <input wire:model="newPostTitle" type="text" placeholder="e.g. How does the sorting algorithm work?"
                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-xl text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                @error('newPostTitle')
                    <span class="text-xs text-rose-500 mt-1">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-zinc-300 mb-1">Details</label>
                <textarea wire:model="newPostBody" rows="4" placeholder="Describe your question in detail..."
                    class="w-full px-4 py-2.5 bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-xl text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none"></textarea>
                @error('newPostBody')
                    <span class="text-xs text-rose-500 mt-1">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex gap-3 justify-end">
                <button wire:click="toggleNewPostForm"
                    class="px-4 py-2 text-sm font-bold text-slate-600 dark:text-zinc-400 bg-slate-100 dark:bg-zinc-800 rounded-xl hover:bg-slate-200 dark:hover:bg-zinc-700 transition-all">
                    Cancel
                </button>
                <button wire:click="createPost"
                    class="px-4 py-2 text-sm font-bold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition-all active:scale-95">
                    Post Question
                </button>
            </div>
        </div>
    @endif

    {{-- Discussion Threads --}}
    <div class="space-y-4">
        @forelse($posts as $post)
            <div
                class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 overflow-hidden">
                {{-- Question --}}
                <div class="p-5">
                    <div class="flex items-start gap-3">
                        <div
                            class="size-9 rounded-full bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-bold text-xs shrink-0">
                            {{ strtoupper(substr($post->user->name, 0, 2)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span
                                    class="text-sm font-bold text-slate-900 dark:text-white">{{ $post->user->name }}</span>
                                @if ($post->user_id === $course->user_id)
                                    <span
                                        class="px-2 py-0.5 bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 text-[9px] font-black uppercase tracking-widest rounded-full">Instructor</span>
                                @endif
                                <span class="text-xs text-slate-400">{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">{{ $post->title }}</h3>
                            <p class="text-sm text-slate-600 dark:text-zinc-400 whitespace-pre-wrap">{{ $post->body }}
                            </p>
                            <div class="mt-3 flex items-center gap-4">
                                <button wire:click="startReply({{ $post->id }})"
                                    class="inline-flex items-center text-xs font-bold text-slate-500 hover:text-indigo-600 transition-colors">
                                    <span class="material-icons text-sm mr-1">reply</span>
                                    Reply ({{ $post->replies_count }})
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Replies --}}
                @if ($post->replies->count() > 0)
                    <div class="border-t border-slate-100 dark:border-zinc-800 bg-slate-50/50 dark:bg-zinc-950/30">
                        @foreach ($post->replies as $reply)
                            <div
                                class="p-4 pl-14 {{ !$loop->last ? 'border-b border-slate-100 dark:border-zinc-800' : '' }} {{ $reply->is_solution ? 'bg-emerald-50/50 dark:bg-emerald-900/10' : '' }}">
                                <div class="flex items-start gap-3">
                                    <div
                                        class="size-7 rounded-full bg-slate-100 dark:bg-zinc-800 flex items-center justify-center text-slate-500 font-bold text-[10px] shrink-0">
                                        {{ strtoupper(substr($reply->user->name, 0, 2)) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span
                                                class="text-xs font-bold text-slate-800 dark:text-zinc-200">{{ $reply->user->name }}</span>
                                            @if ($reply->user_id === $course->user_id)
                                                <span
                                                    class="px-1.5 py-0.5 bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 text-[8px] font-black uppercase tracking-widest rounded-full">Instructor</span>
                                            @endif
                                            @if ($reply->is_solution)
                                                <span
                                                    class="inline-flex items-center px-1.5 py-0.5 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-[8px] font-black uppercase tracking-widest rounded-full">
                                                    <span class="material-icons text-[10px] mr-0.5">check_circle</span>
                                                    Solution
                                                </span>
                                            @endif
                                            <span
                                                class="text-[10px] text-slate-400">{{ $reply->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-sm text-slate-600 dark:text-zinc-400 whitespace-pre-wrap">
                                            {{ $reply->body }}</p>
                                        @if (Auth::id() === $course->user_id && !$reply->is_solution)
                                            <button wire:click="markAsSolution({{ $reply->id }})"
                                                class="mt-2 inline-flex items-center text-[10px] font-bold text-emerald-600 hover:text-emerald-700 transition-colors uppercase tracking-wider">
                                                <span class="material-icons text-xs mr-0.5">check_circle</span>
                                                Mark as Solution
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Reply Form --}}
                @if ($replyingTo === $post->id)
                    <div
                        class="p-4 pl-14 border-t border-slate-100 dark:border-zinc-800 bg-slate-50/30 dark:bg-zinc-950/20">
                        <div class="flex gap-3">
                            <textarea wire:model="replyBody" rows="2" placeholder="Write your reply..."
                                class="flex-1 px-3 py-2 bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-xl text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none"></textarea>
                            <div class="flex flex-col gap-2">
                                <button wire:click="submitReply"
                                    class="px-3 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition-all active:scale-95">
                                    Reply
                                </button>
                                <button wire:click="cancelReply"
                                    class="px-3 py-2 bg-slate-100 dark:bg-zinc-800 text-slate-500 text-xs font-bold rounded-xl hover:bg-slate-200 dark:hover:bg-zinc-700 transition-all">
                                    Cancel
                                </button>
                            </div>
                        </div>
                        @error('replyBody')
                            <span class="text-xs text-rose-500 mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                @endif
            </div>
        @empty
            <div
                class="p-12 text-center bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800">
                <span class="material-icons text-slate-200 dark:text-zinc-700 text-5xl mb-3">forum</span>
                <p class="text-slate-500 font-medium">No discussions yet.</p>
                <p class="text-xs text-slate-400 mt-1">Be the first to ask a question!</p>
            </div>
        @endforelse
    </div>
</div>
