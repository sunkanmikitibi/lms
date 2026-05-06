<div class="space-y-4">
    @if ($announcements->count() > 0)
        <div
            class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-zinc-800 bg-slate-50/50 dark:bg-zinc-800/30">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <span class="material-icons text-base">campaign</span>
                    Course Announcements
                </h3>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-zinc-800">
                @foreach ($announcements as $announcement)
                    <div class="px-6 py-4 hover:bg-slate-50/30 dark:hover:bg-zinc-800/20 transition-colors">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h4 class="font-bold text-slate-900 dark:text-white text-sm">{{ $announcement->title }}
                                </h4>
                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $announcement->author->name }} •
                                    {{ $announcement->published_at->diffForHumans() }}
                                </p>
                                <p class="text-sm text-slate-700 dark:text-slate-300 mt-2 line-clamp-2">
                                    {{ $announcement->content }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
