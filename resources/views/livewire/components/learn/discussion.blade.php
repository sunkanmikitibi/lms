<div class="space-y-8">
    <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 p-6 shadow-sm">
        <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-widest mb-4">Ask a Question</h3>
        <form wire:submit.prevent="postQuestion" class="space-y-4">
            <textarea wire:model="content" rows="3" placeholder="What's on your mind regarding this lesson?"
                class="w-full px-4 py-3 bg-slate-50 dark:bg-zinc-950 border-transparent rounded-xl focus:ring-2 focus:ring-indigo-600 focus:bg-white dark:focus:bg-zinc-900 transition-all text-sm"></textarea>
            @error('content')
                <span class="text-xs text-rose-500 font-bold block">{{ $message }}</span>
            @enderror
            <div class="flex justify-end">
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-700 transition-all active:scale-95 shadow-md shadow-indigo-600/10">
                    Post Question
                </button>
            </div>
        </form>
    </div>

    <!-- Questions List -->
    <div class="space-y-6">
        @forelse($questions as $question)
            <div class="space-y-4">
                <div class="flex items-start gap-4">
                    <div
                        class="size-10 rounded-full bg-slate-100 dark:bg-zinc-800 flex items-center justify-center text-slate-600 dark:text-slate-400 font-bold text-xs flex-shrink-0">
                        {{ $question->user->initials() }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span
                                class="text-sm font-bold text-slate-900 dark:text-white">{{ $question->user->name }}</span>
                            <span
                                class="text-[10px] text-slate-400 font-medium uppercase tracking-tight">{{ $question->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-slate-600 dark:text-zinc-400 leading-relaxed">
                            {{ $question->content }}
                        </p>
                    </div>
                </div>

                <!-- Answers -->
                <div class="ml-14 space-y-4 border-l-2 border-slate-100 dark:border-zinc-800 pl-6">
                    @foreach ($question->answers as $answer)
                        <div class="flex items-start gap-3">
                            <div
                                class="size-8 rounded-full bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-bold text-[10px] flex-shrink-0">
                                {{ $answer->user->initials() }}
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span
                                        class="text-xs font-bold text-slate-900 dark:text-white">{{ $answer->user->name }}</span>
                                    @if ($answer->user_id === $lesson->section->course->user_id)
                                        <span
                                            class="px-2 py-0.5 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-400 text-[8px] font-black uppercase rounded-full tracking-widest">Instructor</span>
                                    @endif
                                    <span
                                        class="text-[9px] text-slate-400 font-medium">{{ $answer->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-xs text-slate-600 dark:text-zinc-400 leading-relaxed">
                                    {{ $answer->content }}
                                </p>
                            </div>
                        </div>
                    @endforeach

                    <!-- Reply Form -->
                    <div class="mt-4">
                        <form wire:submit.prevent="postAnswer({{ $question->id }})" class="relative">
                            <input wire:model="answerContent.{{ $question->id }}" type="text"
                                placeholder="Reply to this question..."
                                class="w-full pl-4 pr-12 py-2.5 bg-slate-50 dark:bg-zinc-950 border-transparent rounded-lg focus:ring-2 focus:ring-indigo-600 focus:bg-white dark:focus:bg-zinc-900 transition-all text-xs">
                            <button type="submit"
                                class="absolute right-2 top-1.5 p-1 text-indigo-600 hover:bg-slate-100 dark:hover:bg-zinc-800 rounded-md transition-colors">
                                <span class="material-icons text-sm">send</span>
                            </button>
                        </form>
                        @error('answerContent.' . $question->id)
                            <span class="text-[10px] text-rose-500 font-bold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        @empty
            <div
                class="py-12 text-center bg-slate-50 dark:bg-zinc-800/20 rounded-2xl border border-dashed border-slate-200 dark:border-zinc-800">
                <span class="material-icons text-slate-300 text-4xl mb-2">forum</span>
                <p class="text-slate-500 font-medium text-sm">No discussions yet. Be the first to ask!</p>
            </div>
        @endforelse
    </div>
</div>
