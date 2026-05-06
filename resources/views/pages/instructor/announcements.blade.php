<div class="max-w-5xl mx-auto py-8 px-4">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">Course Announcements</h1>
            <p class="text-slate-500 mt-1">{{ $course->title }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('instructor.courses.edit', $course) }}"
                class="text-sm font-bold text-slate-600 hover:text-indigo-600 flex items-center gap-2 transition-colors"
                wire:navigate>
                <span class="material-icons text-sm">arrow_back</span>
                Back to Course
            </a>
            <flux:button wire:click="create" variant="primary" class="!bg-indigo-600">
                <span class="material-icons text-sm mr-2">campaign</span>
                New Announcement
            </flux:button>
        </div>
    </div>

    <!-- Announcements List -->
    <div class="space-y-4">
        @forelse($announcements as $announcement)
            <div
                class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm p-6">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $announcement->title }}</h3>
                        <div class="flex items-center gap-3 mt-2 text-xs text-slate-500">
                            <span>{{ $announcement->author->name }}</span>
                            <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                            <span>{{ $announcement->published_at?->diffForHumans() ?? 'Draft' }}</span>
                            @if ($announcement->published_at && $announcement->published_at->isFuture())
                                <span
                                    class="px-2 py-1 bg-amber-100 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 rounded-lg font-bold">
                                    Scheduled
                                </span>
                            @endif
                        </div>
                        <div class="mt-4 text-slate-700 dark:text-slate-300 prose prose-sm max-w-none">
                            {!! nl2br(e($announcement->content)) !!}
                        </div>
                    </div>
                    <div class="flex items-center gap-2 ml-4">
                        <flux:button wire:click="edit({{ $announcement->id }})" variant="ghost" size="sm">
                            <span class="material-icons text-sm">edit</span>
                        </flux:button>
                        <flux:button wire:click="delete({{ $announcement->id }})" variant="ghost" size="sm"
                            class="!text-red-500"
                            onclick="confirm('Delete this announcement?') || event.stopImmediatePropagation()">
                            <span class="material-icons text-sm">delete</span>
                        </flux:button>
                    </div>
                </div>
            </div>
        @empty
            <div
                class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm p-12 text-center">
                <span class="material-icons text-6xl text-slate-300 dark:text-zinc-700">campaign</span>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mt-4">No announcements yet</h3>
                <p class="text-slate-500 mt-2">Create your first announcement to keep students informed.</p>
            </div>
        @endforelse
    </div>

    <!-- Create/Edit Modal -->
    <flux:modal name="announcement-modal" wire:model="showModal" class="min-w-[600px]">
        <form wire:submit="save" class="space-y-6">
            <div>
                <flux:heading size="lg">{{ $editingId ? 'Edit Announcement' : 'New Announcement' }}</flux:heading>
                <flux:subheading>Share important updates with all enrolled students.</flux:subheading>
            </div>

            <flux:input wire:model="title" label="Title" placeholder="e.g. Important Update: New Assignment Posted"
                required />

            <flux:textarea wire:model="content" label="Message" rows="8"
                placeholder="Write your announcement here..." required />

            <flux:input wire:model="published_at" type="datetime-local" label="Publish Date (Optional)"
                description="Leave empty to publish immediately, or schedule for later" />

            <div class="flex gap-3 justify-end mt-8">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancel</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary" class="!bg-indigo-600">
                    {{ $editingId ? 'Update' : 'Publish' }} Announcement
                </flux:button>
            </div>
        </form>
    </flux:modal>

    @if (session()->has('message'))
        <div
            class="fixed bottom-4 right-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 p-4 rounded-xl shadow-lg">
            <p class="text-sm text-emerald-800 dark:text-emerald-400 font-medium">{{ session('message') }}</p>
        </div>
    @endif
</div>
