<div
    class="flex h-[calc(100vh-120px)] bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-lg">
    <!-- Sidebar -->
    <div class="w-1/3 border-r border-zinc-200 dark:border-zinc-800 flex flex-col bg-zinc-50 dark:bg-zinc-900/50">
        <div class="p-4 border-b border-zinc-200 dark:border-zinc-800">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Messages</h2>
        </div>
        <div class="flex-1 overflow-y-auto" wire:poll.5s>
            @forelse($conversations as $conversation)
                @php
                    $otherUser =
                        $conversation->student_id === auth()->id() ? $conversation->instructor : $conversation->student;
                    $isActive = $activeConversationId === $conversation->id;
                    $hasUnread =
                        $conversation->messages
                            ->where('sender_id', '!=', auth()->id())
                            ->where('is_read', false)
                            ->count() > 0;
                @endphp
                <button wire:click="selectConversation({{ $conversation->id }})"
                    class="w-full text-left p-4 hover:bg-white dark:hover:bg-zinc-800 transition-colors border-b border-zinc-100 dark:border-zinc-800/50 {{ $isActive ? 'bg-white dark:bg-zinc-800 border-l-4 border-l-indigo-600' : 'border-l-4 border-l-transparent' }}">
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <div
                                class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-700 dark:text-indigo-400 font-bold">
                                {{ substr($otherUser->name, 0, 1) }}
                            </div>
                            @if ($hasUnread)
                                <span
                                    class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full border-2 border-white dark:border-zinc-900"></span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-baseline mb-1">
                                <span
                                    class="font-bold text-sm text-zinc-900 dark:text-white truncate">{{ $otherUser->name }}</span>
                                <span
                                    class="text-[10px] text-zinc-500">{{ $conversation->updated_at->shortAbsoluteDiffForHumans() }}</span>
                            </div>
                            <p
                                class="text-xs text-zinc-500 truncate {{ $hasUnread ? 'font-bold text-zinc-800 dark:text-zinc-200' : '' }}">
                                {{ $conversation->latestMessage->body ?? 'No messages yet' }}
                            </p>
                        </div>
                    </div>
                </button>
            @empty
                <div class="p-8 text-center text-zinc-500">
                    <p class="text-sm">No conversations yet.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Chat Area -->
    <div class="w-2/3 flex flex-col bg-white dark:bg-zinc-900">
        @if ($activeConversation)
            @php
                $otherUser =
                    $activeConversation->student_id === auth()->id()
                        ? $activeConversation->instructor
                        : $activeConversation->student;
            @endphp
            <!-- Header -->
            <div
                class="p-4 border-b border-zinc-200 dark:border-zinc-800 flex items-center gap-3 shadow-sm bg-white dark:bg-zinc-900 z-10">
                <div
                    class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-700 dark:text-indigo-400 font-bold text-sm">
                    {{ substr($otherUser->name, 0, 1) }}
                </div>
                <div>
                    <h3 class="font-bold text-zinc-900 dark:text-white">{{ $otherUser->name }}</h3>
                    <p class="text-xs text-zinc-500">{{ $otherUser->email }}</p>
                </div>
            </div>

            <!-- Messages -->
            <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-zinc-50 dark:bg-zinc-950/30" wire:poll.3s="markAsRead">
                @foreach ($messages as $msg)
                    @php $isMe = $msg->sender_id === auth()->id(); @endphp
                    <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                        <div
                            class="max-w-[70%] {{ $isMe ? 'bg-indigo-600 text-white rounded-br-none' : 'bg-white dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700 rounded-bl-none' }} rounded-2xl p-3 px-4 shadow-sm">
                            <p class="text-sm leading-relaxed">{{ $msg->body }}</p>
                            <div class="text-[10px] mt-1 {{ $isMe ? 'text-indigo-200' : 'text-zinc-400' }} text-right">
                                {{ $msg->created_at->format('H:i') }}
                                @if ($isMe)
                                    <span class="ml-1">{{ $msg->is_read ? '✓✓' : '✓' }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Input -->
            <div class="p-4 border-t border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
                <form wire:submit.prevent="sendMessage" class="flex gap-2">
                    <input wire:model="newMessage" type="text" placeholder="Type a message..."
                        class="flex-1 rounded-xl border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 text-zinc-900 dark:text-white focus:ring-indigo-600 font-sans">
                    <button type="submit"
                        class="p-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20 disabled:opacity-50"
                        wire:loading.attr="disabled">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </button>
                </form>
            </div>
        @else
            <div class="flex-1 flex flex-col items-center justify-center text-zinc-400">
                <svg class="w-16 h-16 mb-4 text-zinc-200 dark:text-zinc-800" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                    </path>
                </svg>
                <p class="font-medium">Select a conversation to start chatting</p>
            </div>
        @endif
    </div>
</div>
