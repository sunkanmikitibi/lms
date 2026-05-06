<div class="h-screen flex bg-slate-50 dark:bg-zinc-900">
    <!-- Conversations List -->
    <div class="w-80 border-r border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 flex flex-col">
        <div class="p-4 border-b border-slate-200 dark:border-zinc-800">
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">Messages</h2>
        </div>

        <div class="flex-1 overflow-y-auto">
            @forelse($conversations as $conversation)
                @php
                    $otherUser = $conversation->users->where('id', '!=', auth()->id())->first();
                    $unreadCount = $conversation->getUnreadCountForUser(auth()->id());
                @endphp
                <button wire:click="selectConversation({{ $conversation->id }})"
                    class="w-full p-4 border-b border-slate-100 dark:border-zinc-800 hover:bg-slate-50 dark:hover:bg-zinc-800/50 transition-colors text-left {{ $selectedConversationId == $conversation->id ? 'bg-indigo-50 dark:bg-indigo-900/20' : '' }}">
                    <div class="flex items-start justify-between">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <h3 class="font-bold text-sm text-slate-900 dark:text-white truncate">
                                    {{ $otherUser->name }}
                                </h3>
                                @if ($unreadCount > 0)
                                    <span class="px-2 py-0.5 bg-indigo-600 text-white text-xs rounded-full font-bold">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 mt-1 truncate">
                                {{ $conversation->subject ?? 'No subject' }}
                            </p>
                            @if ($conversation->latestMessage)
                                <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 truncate">
                                    {{ Str::limit($conversation->latestMessage->body, 50) }}
                                </p>
                            @endif
                        </div>
                        <span class="text-[10px] text-slate-400 ml-2">
                            {{ $conversation->last_message_at?->diffForHumans(null, true) }}
                        </span>
                    </div>
                </button>
            @empty
                <div class="p-8 text-center">
                    <span class="material-icons text-4xl text-slate-300 dark:text-zinc-700">inbox</span>
                    <p class="text-sm text-slate-500 mt-2">No conversations yet</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Chat Window -->
    <div class="flex-1 flex flex-col">
        @if ($selectedConversation)
            @php
                $otherUser = $selectedConversation->users->where('id', '!=', auth()->id())->first();
            @endphp

            <!-- Chat Header -->
            <div class="p-4 border-b border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
                <h3 class="font-bold text-slate-900 dark:text-white">{{ $otherUser->name }}</h3>
                <p class="text-xs text-slate-500">{{ $selectedConversation->subject }}</p>
            </div>

            <!-- Messages -->
            <div class="flex-1 overflow-y-auto p-4 space-y-4">
                @foreach ($selectedConversation->messages as $message)
                    <div class="flex {{ $message->user_id == auth()->id() ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-md">
                            <div
                                class="flex items-center gap-2 mb-1 {{ $message->user_id == auth()->id() ? 'justify-end' : '' }}">
                                <span class="text-xs font-bold text-slate-600 dark:text-slate-400">
                                    {{ $message->user->name }}
                                </span>
                                <span class="text-[10px] text-slate-400">
                                    {{ $message->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <div
                                class="px-4 py-2 rounded-2xl {{ $message->user_id == auth()->id() ? 'bg-indigo-600 text-white' : 'bg-slate-100 dark:bg-zinc-800 text-slate-900 dark:text-white' }}">
                                <p class="text-sm">{{ $message->body }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Message Input -->
            <div class="p-4 border-t border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
                <form wire:submit="sendMessage" class="flex gap-2">
                    <input type="text" wire:model="newMessage" placeholder="Type a message..."
                        class="flex-1 px-4 py-2 border border-slate-200 dark:border-zinc-700 rounded-xl bg-white dark:bg-zinc-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                        required>
                    <button type="submit"
                        class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold transition-colors">
                        Send
                    </button>
                </form>
            </div>
        @else
            <div class="flex-1 flex items-center justify-center">
                <div class="text-center">
                    <span class="material-icons text-6xl text-slate-300 dark:text-zinc-700">chat_bubble_outline</span>
                    <p class="text-slate-500 mt-4">Select a conversation to start messaging</p>
                </div>
            </div>
        @endif
    </div>
</div>
