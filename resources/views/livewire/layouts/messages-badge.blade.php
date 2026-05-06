<div wire:poll.10s>
    <flux:sidebar.item icon="chat-bubble-left-right" :href="route('messages')" :current="request()->routeIs('messages')"
        wire:navigate class="rounded-xl font-medium">
        <span class="flex items-center justify-between w-full">
            {{ __('Messages') }}
            @if ($this->unreadCount > 0)
                <span
                    class="ml-2 inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-[10px] font-black text-white bg-rose-500 rounded-full animate-pulse">
                    {{ $this->unreadCount > 99 ? '99+' : $this->unreadCount }}
                </span>
            @endif
        </span>
    </flux:sidebar.item>
</div>
