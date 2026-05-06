<div class="p-8 pb-24">
    <div class="mb-10 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">Manage Roles</h1>
            <p class="text-slate-500 mt-1">Define system roles and assign permissions to them.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Roles List -->
        <div class="lg:col-span-2 space-y-6">
            @foreach ($roles as $role)
                <div
                    class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-100 dark:border-zinc-800 shadow-sm overflow-hidden transition hover:shadow-md">
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white uppercase tracking-wide">
                                    {{ $role->name }}</h3>
                                @if ($role->name === 'admin')
                                    <span
                                        class="px-2 py-0.5 bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 text-[10px] font-bold rounded-full uppercase">System
                                        Role</span>
                                @endif
                            </div>
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @forelse($role->permissions as $permission)
                                    <span
                                        class="px-2.5 py-1 bg-slate-50 dark:bg-zinc-800 text-slate-600 dark:text-slate-400 text-xs font-medium rounded-lg border border-slate-100 dark:border-zinc-700">
                                        {{ $permission->name }}
                                    </span>
                                @empty
                                    <span class="text-xs text-slate-400 italic">No permissions assigned</span>
                                @endforelse
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <flux:button variant="ghost" icon="pencil-square" wire:click="editRole({{ $role->id }})"
                                class="size-9 rounded-xl" />
                            @if ($role->name !== 'admin')
                                <flux:button variant="ghost" icon="trash" wire:click="deleteRole({{ $role->id }})"
                                    class="size-9 rounded-xl text-red-500 hover:text-red-600" />
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Role Form -->
        <div class="space-y-8">
            <div
                class="bg-white dark:bg-zinc-900 p-8 rounded-3xl border border-slate-100 dark:border-zinc-800 shadow-sm sticky top-8">
                @if ($editingRoleId)
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6">Edit Role: <span
                            class="text-indigo-600">{{ $editingRoleName }}</span></h3>

                    <div class="space-y-6">
                        <flux:input label="Role Name" wire:model="editingRoleName" />

                        <div>
                            <label
                                class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">Permissions</label>
                            <div class="grid grid-cols-1 gap-2 max-h-64 overflow-y-auto pr-2 custom-scrollbar">
                                @foreach ($permissions as $permission)
                                    <label
                                        class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-zinc-800/50 rounded-xl cursor-pointer hover:bg-slate-100 dark:hover:bg-zinc-800 transition border border-slate-100 dark:border-zinc-700">
                                        <input type="checkbox" wire:model="selectedPermissions"
                                            value="{{ $permission->name }}"
                                            class="size-4 rounded text-indigo-600 focus:ring-indigo-600 border-slate-300 dark:border-zinc-600 dark:bg-zinc-700">
                                        <span
                                            class="text-sm font-medium text-slate-700 dark:text-slate-300 capitalize">{{ $permission->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <flux:button variant="primary" wire:click="updateRole" class="flex-1 rounded-xl">Save
                                Changes</flux:button>
                            <flux:button variant="ghost" wire:click="cancelEdit" class="rounded-xl">Cancel</flux:button>
                        </div>
                    </div>
                @else
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6">Create New Role</h3>
                    <div class="space-y-6">
                        <flux:input label="Role Name" placeholder="e.g. moderator" wire:model="newRoleName" />
                        <flux:button variant="primary" wire:click="createRole" class="w-full rounded-xl">Create Role
                        </flux:button>
                        <p class="text-xs text-slate-500 text-center italic">Assign permissions after creating the role.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
