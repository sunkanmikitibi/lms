<div class="p-8 pb-24">
    <div class="mb-10 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">Manage Permissions</h1>
            <p class="text-slate-500 mt-1">Define granular system permissions that can be assigned to roles.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Permissions List -->
        <div class="lg:col-span-2">
            <div
                class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-100 dark:border-zinc-800 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 dark:bg-zinc-950">
                                <th class="px-8 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">
                                    Permission Name</th>
                                <th
                                    class="px-8 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                            @foreach ($permissions as $permission)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-zinc-800/50 transition">
                                    <td class="px-8 py-5">
                                        <span
                                            class="font-bold text-slate-900 dark:text-white capitalize">{{ $permission->name }}</span>
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <flux:button variant="ghost" icon="trash"
                                            wire:click="deletePermission({{ $permission->id }})"
                                            class="size-9 rounded-xl text-red-500 hover:text-red-600" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Permission Form -->
        <div class="space-y-8">
            <div
                class="bg-white dark:bg-zinc-900 p-8 rounded-3xl border border-slate-100 dark:border-zinc-800 shadow-sm sticky top-8">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6">Create New Permission</h3>
                <div class="space-y-6">
                    <flux:input label="Permission Name" placeholder="e.g. edit posts" wire:model="newPermissionName" />
                    <flux:button variant="primary" wire:click="createPermission" class="w-full rounded-xl">Create
                        Permission</flux:button>
                    <p class="text-xs text-slate-500 text-center italic">Example: manage users, edit courses, view
                        reports.</p>
                </div>
            </div>
        </div>
    </div>
</div>
