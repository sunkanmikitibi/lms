<div class="p-8 pb-24">
    <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">Withdrawals</h1>
            <p class="text-slate-500 mt-1">Request payouts and track your withdrawal history.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-slate-100 dark:border-zinc-700 shadow-sm overflow-hidden relative group">
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Available Balance</h3>
            <p class="text-3xl font-black text-slate-900 dark:text-white">₦{{ number_format($availableBalance) }}</p>
            <div class="mt-4 flex items-center gap-1 text-emerald-600 text-[10px] font-bold">
                <flux:icon name="banknotes" class="size-4" />
                <span>Ready for withdrawal</span>
            </div>
            <div
                class="absolute -right-4 -bottom-4 size-20 bg-emerald-50 dark:bg-emerald-900/10 rounded-full group-hover:scale-110 transition-transform">
            </div>
        </div>

        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-slate-100 dark:border-zinc-700 shadow-sm overflow-hidden relative group">
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Pending Payouts</h3>
            <p class="text-3xl font-black text-slate-900 dark:text-white">₦{{ number_format($pendingWithdrawal) }}</p>
            <div class="mt-4 flex items-center gap-1 text-amber-600 text-[10px] font-bold">
                <flux:icon name="clock" class="size-4" />
                <span>Currently processing</span>
            </div>
            <div
                class="absolute -right-4 -bottom-4 size-20 bg-amber-50 dark:bg-amber-900/10 rounded-full group-hover:scale-110 transition-transform">
            </div>
        </div>

        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-slate-100 dark:border-zinc-700 shadow-sm overflow-hidden relative group">
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Withdrawn</h3>
            <p class="text-3xl font-black text-slate-900 dark:text-white">₦{{ number_format($alreadyWithdrawn) }}</p>
            <div class="mt-4 flex items-center gap-1 text-indigo-600 text-[10px] font-bold">
                <flux:icon name="check-circle" class="size-4" />
                <span>Successfully paid out</span>
            </div>
            <div
                class="absolute -right-4 -bottom-4 size-20 bg-indigo-50 dark:bg-indigo-900/10 rounded-full group-hover:scale-110 transition-transform">
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Withdrawal Form -->
        <div class="lg:col-span-1">
            <div
                class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-100 dark:border-zinc-800 p-8 shadow-sm h-fit sticky top-8">
                <h2 class="text-xl font-bold mb-6 text-slate-900 dark:text-white">Request Payout</h2>

                <form wire:submit.prevent="requestWithdrawal" class="space-y-6">
                    <flux:input label="Amount (₦)" placeholder="Min 1,000" wire:model="amount" type="number" />

                    <div class="pt-4 border-t border-slate-50 dark:border-zinc-800 pt-6">
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Bank Details</h4>
                        <div class="space-y-4">
                            <flux:input label="Bank Name" placeholder="e.g. First Bank" wire:model="bank_name" />
                            <flux:input label="Account Number" placeholder="10 digits" wire:model="account_number" />
                            <flux:input label="Account Name" placeholder="Full name on account"
                                wire:model="account_name" />
                        </div>
                    </div>

                    @if (session()->has('success'))
                        <div
                            class="p-4 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 text-sm font-bold rounded-xl border border-emerald-100 dark:border-emerald-800/50">
                            {{ session('success') }}
                        </div>
                    @endif

                    <flux:button variant="primary" type="submit" class="w-full py-3 rounded-xl font-bold"
                        wire:loading.attr="disabled">
                        <span wire:loading.class="hidden">Submit Request</span>
                        <span wire:loading>Processing...</span>
                    </flux:button>
                </form>
            </div>
        </div>

        <!-- History -->
        <div class="lg:col-span-2">
            <div
                class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-100 dark:border-zinc-800 shadow-sm overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 dark:border-zinc-800">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Withdrawal History</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr
                                class="bg-slate-50/50 dark:bg-zinc-950/50 border-b border-slate-100 dark:border-zinc-800">
                                <th
                                    class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest text-[10px]">
                                    Date / Amount</th>
                                <th
                                    class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest text-[10px]">
                                    Account Details</th>
                                <th
                                    class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest text-[10px]">
                                    Status</th>
                                <th
                                    class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest text-[10px]">
                                    Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 dark:divide-zinc-800/50">
                            @forelse($requests as $request)
                                <tr class="hover:bg-slate-50/30 dark:hover:bg-zinc-800/20 transition group">
                                    <td class="px-8 py-5">
                                        <p class="text-sm font-bold text-slate-900 dark:text-white">
                                            ₦{{ number_format($request->amount) }}</p>
                                        <p class="text-xs text-slate-500">{{ $request->created_at->format('M d, Y') }}
                                        </p>
                                    </td>
                                    <td class="px-8 py-5">
                                        <p class="text-xs font-bold text-slate-800 dark:text-zinc-200">
                                            {{ $request->bank_details['bank_name'] }}</p>
                                        <p class="text-[10px] text-slate-500 font-mono">
                                            {{ $request->bank_details['account_number'] }}</p>
                                        <p class="text-[10px] text-slate-400 capitalize">
                                            {{ $request->bank_details['account_name'] }}</p>
                                    </td>
                                    <td class="px-8 py-5">
                                        <span
                                            class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest 
                                            {{ $request->status === 'pending' ? 'bg-amber-50 text-amber-600 dark:bg-amber-900/20' : '' }}
                                            {{ $request->status === 'approved' ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/20' : '' }}
                                            {{ $request->status === 'paid' ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/20' : '' }}
                                            {{ $request->status === 'rejected' ? 'bg-rose-50 text-rose-600 dark:bg-rose-900/20' : '' }}
                                        ">
                                            {{ $request->status }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5">
                                        @if ($request->admin_notes)
                                            <p class="text-[10px] text-slate-500 max-w-[150px] leading-relaxed">
                                                {{ $request->admin_notes }}</p>
                                        @else
                                            <span class="text-xs text-slate-400 italic">No notes</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-20 text-center">
                                        <flux:icon name="banknotes"
                                            class="size-12 text-slate-200 dark:text-zinc-800 mx-auto mb-4" />
                                        <p class="text-slate-500">No withdrawal requests yet.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($requests->hasPages())
                    <div class="p-6 bg-slate-50/50 dark:bg-zinc-950/30 border-t border-slate-100 dark:border-zinc-800">
                        {{ $requests->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
