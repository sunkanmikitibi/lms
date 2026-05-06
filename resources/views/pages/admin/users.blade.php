<div class="p-8">
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">User Management</h1>
            <p class="text-slate-500 mt-1">Manage platform users, update roles, and monitor engagement.</p>
        </div>
        <div class="flex items-center gap-2">
            @if (session()->has('success'))
                <div
                    class="px-4 py-2 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 text-sm font-medium rounded-lg">
                    {{ session('success') }}
                </div>
            @endif
            @if (session()->has('error'))
                <div
                    class="px-4 py-2 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 text-sm font-medium rounded-lg">
                    {{ session('error') }}
                </div>
            @endif
        </div>
    </div>

    <!-- Filters & Search -->
    <div
        class="bg-white dark:bg-zinc-900 p-4 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm mb-8 flex flex-col md:flex-row gap-4">
        <div class="flex-1 relative">
            <span class="material-icons text-slate-400 absolute left-3 top-3 text-sm">search</span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search by name or email..."
                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 dark:bg-zinc-950 border-transparent rounded-xl focus:ring-2 focus:ring-indigo-600 focus:bg-white dark:focus:bg-zinc-900 transition-all text-sm">
        </div>
        <div class="flex items-center gap-3">
            <select wire:model.live="roleFilter"
                class="bg-slate-50 dark:bg-zinc-950 border-transparent rounded-xl py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-indigo-600 transition-all">
                <option value="">All Roles</option>
                <option value="admin">Admin</option>
                <option value="instructor">Instructor</option>
                <option value="student">Student</option>
            </select>
        </div>
    </div>

    <!-- User Table -->
    <div
        class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 dark:bg-zinc-950/50 border-b border-slate-200 dark:border-zinc-800">
                        <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-widest">User</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-widest">Role</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-widest">Points</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-widest">Joined</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-widest text-right">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="size-10 rounded-full bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-bold text-sm">
                                        {{ $user->initials() }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $user->name }}
                                        </p>
                                        <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest
                                    {{ $user->role === 'admin' ? 'bg-rose-50 text-rose-600 dark:bg-rose-900/20' : '' }}
                                    {{ $user->role === 'instructor' ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/20' : '' }}
                                    {{ $user->role === 'student' ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/20' : '' }}
                                ">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-slate-600 dark:text-slate-400">
                                {{ number_format($user->points) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <flux:dropdown>
                                    <flux:button variant="ghost" icon="ellipsis-horizontal" size="sm" />
                                    <flux:menu>
                                        <flux:menu.group heading="Change Role">
                                            <flux:menu.item wire:click="updateUserRole({{ $user->id }}, 'admin')"
                                                icon="shield-check">Make Admin</flux:menu.item>
                                            <flux:menu.item
                                                wire:click="updateUserRole({{ $user->id }}, 'instructor')"
                                                icon="academic-cap">Make Instructor</flux:menu.item>
                                            <flux:menu.item wire:click="updateUserRole({{ $user->id }}, 'student')"
                                                icon="user">Make Student</flux:menu.item>
                                        </flux:menu.group>
                                    </flux:menu>
                                </flux:dropdown>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <flux:icon name="user-group" class="size-12 mx-auto mb-4 opacity-10" />
                                <p class="text-slate-500">No users found matching your criteria.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="px-6 py-4 bg-slate-50 dark:bg-zinc-950/50 border-t border-slate-200 dark:border-zinc-800">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
