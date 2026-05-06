<div class="flex h-full w-full flex-1 flex-col gap-4">
    <div class="grid auto-rows-min gap-4 md:grid-cols-3">
        <!-- Users Card -->
        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-neutral-200 dark:border-neutral-700 shadow-sm">
            <h3 class="text-sm font-medium text-zinc-500 uppercase tracking-wider">Total Users</h3>
            <p class="text-4xl font-black mt-2 text-zinc-900 dark:text-white">{{ number_format($totalUsers) }}</p>
            <div
                class="mt-4 flex items-center gap-1 {{ $userGrowth >= 0 ? 'text-emerald-600' : 'text-rose-600' }} text-xs font-bold">
                <flux:icon name="{{ $userGrowth >= 0 ? 'arrow-trending-up' : 'arrow-trending-down' }}" class="size-4" />
                <span>{{ number_format(abs($userGrowth), 1) }}% from last month</span>
            </div>
        </div>

        <!-- Courses Card -->
        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-neutral-200 dark:border-neutral-700 shadow-sm">
            <h3 class="text-sm font-medium text-zinc-500 uppercase tracking-wider">Active Courses</h3>
            <p class="text-4xl font-black mt-2 text-zinc-900 dark:text-white">{{ $totalCourses }}</p>
            <div class="mt-4 flex items-center gap-1 text-indigo-600 text-xs font-bold">
                <flux:icon name="academic-cap" class="size-4" />
                <span>All disciplines</span>
            </div>
        </div>

        <!-- Revenue Card -->
        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-neutral-200 dark:border-neutral-700 shadow-sm">
            <h3 class="text-sm font-medium text-zinc-500 uppercase tracking-wider">Total Revenue</h3>
            <p class="text-4xl font-black mt-2 text-zinc-900 dark:text-white">₦{{ number_format($totalRevenue) }}</p>
            <div
                class="mt-4 flex items-center gap-1 {{ $revenueGrowth >= 0 ? 'text-emerald-600' : 'text-rose-600' }} text-xs font-bold">
                <flux:icon name="{{ $revenueGrowth >= 0 ? 'arrow-trending-up' : 'arrow-trending-down' }}"
                    class="size-4" />
                <span>{{ number_format(abs($revenueGrowth), 1) }}% this month</span>
            </div>
        </div>
    </div>

    <!-- Recent Activity Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-4">
        <!-- Recent Transactions -->
        <div
            class="bg-white dark:bg-zinc-800 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 shadow-sm">
            <h3 class="text-lg font-bold mb-6 text-zinc-900 dark:text-white flex items-center gap-2">
                <flux:icon name="banknotes" class="size-5 text-emerald-500" />
                Recent Sales
            </h3>
            <div class="space-y-4">
                @forelse($recentTransactions as $tx)
                    <div
                        class="flex items-center justify-between py-3 border-b border-zinc-100 dark:border-zinc-700 last:border-0 last:pb-0">
                        <div class="flex items-center gap-3">
                            <div
                                class="size-10 rounded-full bg-indigo-50 dark:bg-indigo-950/50 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-bold text-sm">
                                {{ $tx->user->initials() }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-zinc-900 dark:text-white">{{ $tx->user->name }}</p>
                                <p class="text-xs text-zinc-500">{{ $tx->plan->name }} •
                                    {{ $tx->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-emerald-600">₦{{ number_format($tx->amount) }}</p>
                            <p class="text-[10px] text-zinc-400 uppercase font-bold">{{ $tx->gateway }}</p>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-zinc-500">
                        <flux:icon name="circle-stack" class="size-8 mx-auto mb-3 opacity-20" />
                        <p class="text-sm">No transaction data yet.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Courses -->
        <div
            class="bg-white dark:bg-zinc-800 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 shadow-sm">
            <h3 class="text-lg font-bold mb-6 text-zinc-900 dark:text-white flex items-center gap-2">
                <flux:icon name="document-duplicate" class="size-5 text-indigo-500" />
                Newly Published
            </h3>
            <div class="space-y-4">
                @forelse($recentCourses as $course)
                    <div
                        class="flex items-center justify-between py-3 border-b border-zinc-100 dark:border-zinc-700 last:border-0 last:pb-0">
                        <div class="flex items-center gap-3">
                            <div
                                class="size-10 rounded-xl bg-slate-50 dark:bg-zinc-900 flex items-center justify-center text-slate-400">
                                <flux:icon name="book-open" class="size-5" />
                            </div>
                            <div>
                                <p class="text-sm font-bold text-zinc-900 dark:text-white">{{ $course->title }}</p>
                                <p class="text-xs text-zinc-500">{{ $course->instructor->name }} •
                                    {{ $course->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span
                            class="text-[10px] font-bold uppercase tracking-widest px-2 py-0.5 rounded bg-indigo-50 text-indigo-600 dark:bg-indigo-900/20 dark:text-indigo-400">{{ $course->status }}</span>
                    </div>
                @empty
                    <div class="py-12 text-center text-zinc-500">
                        <flux:icon name="document-minus" class="size-8 mx-auto mb-3 opacity-20" />
                        <p class="text-sm">No courses have been created.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
