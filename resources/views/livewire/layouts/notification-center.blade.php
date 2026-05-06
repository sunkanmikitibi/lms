<div class="relative">
    <flux:dropdown position="bottom" align="end" class="w-80">
        <flux:button variant="subtle" icon="bell" class="relative">
            @if ($this->unreadCount > 0)
                <span class="absolute top-0 right-0 -mr-1 -mt-1 flex h-4 w-4">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                    <span
                        class="relative inline-flex rounded-full h-4 w-4 bg-rose-500 text-[10px] text-white items-center justify-center font-bold">
                        {{ $this->unreadCount > 9 ? '9+' : $this->unreadCount }}
                    </span>
                </span>
            @endif
        </flux:button>

        <flux:menu class="p-0">
            <div
                class="p-4 border-b border-slate-100 dark:border-zinc-800 flex items-center justify-between bg-slate-50/50 dark:bg-zinc-800/50">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Notifications</h3>
                @if ($this->unreadCount > 0)
                    <button wire:click="markAllAsRead"
                        class="text-[10px] font-black uppercase tracking-widest text-indigo-600 hover:text-indigo-700 transition-colors">
                        Mark all as read
                    </button>
                @endif
            </div>

            <div class="max-h-96 overflow-y-auto divide-y divide-slate-100 dark:divide-zinc-800">
                @forelse($this->notifications as $notification)
                    <div class="p-4 hover:bg-slate-50 dark:hover:bg-zinc-800/50 transition-colors cursor-pointer group"
                        wire:click="markAsRead('{{ $notification->id }}')">
                        <div class="flex gap-3">
                            <div
                                class="size-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 shrink-0">
                                <flux:icon name="{{ $notification->data['icon'] ?? 'bell' }}" class="size-4" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-bold text-slate-900 dark:text-white leading-tight">
                                    {{ $notification->data['title'] }}
                                </p>
                                <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-2">
                                    {{ $notification->data['message'] }}
                                </p>
                                <p class="text-[9px] text-slate-400 mt-1 font-medium uppercase tracking-tighter">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <flux:icon name="bell-slash" class="size-8 mx-auto text-slate-200 dark:text-zinc-700 mb-2" />
                        <p class="text-xs text-slate-500 font-medium">No new notifications</p>
                    </div>
                @endforelse
            </div>

            <div
                class="p-3 border-t border-slate-100 dark:border-zinc-800 bg-slate-50/30 dark:bg-zinc-800/30 text-center">
                <a href="#"
                    class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 dark:hover:text-zinc-300 transition-colors">
                    View All Notifications
                </a>
            </div>
        </flux:menu>
    </flux:dropdown>
</div>
