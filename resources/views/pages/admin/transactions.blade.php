<div class="p-8 pb-24">
    <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">Bank Transactions</h1>
            <p class="text-slate-500 mt-1">Review and verify manual bank transfer payments.</p>
        </div>

        <div class="flex items-center gap-4">
            <select wire:model.live="statusFilter"
                class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-600 transition-all">
                <option value="pending">Pending Verification</option>
                <option value="successful">Successful</option>
                <option value="failed">Rejected/Failed</option>
                <option value="">All Transactions</option>
            </select>
        </div>
    </div>

    @if (session()->has('success'))
        <div
            class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 text-sm font-medium rounded-2xl border border-emerald-100 dark:border-emerald-800/50">
            {{ session('success') }}
        </div>
    @endif

    <div
        class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-100 dark:border-zinc-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-zinc-950/50 border-b border-slate-100 dark:border-zinc-800">
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest text-[10px]">
                            Student / Ref</th>
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest text-[10px]">
                            Plan / Amount</th>
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest text-[10px]">
                            Receipt</th>
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest text-[10px]">
                            Status</th>
                        <th
                            class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest text-[10px] text-right">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-zinc-800/50">
                    @forelse($transactions as $transaction)
                        <tr class="hover:bg-slate-50/30 dark:hover:bg-zinc-800/20 transition group">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="size-10 rounded-full bg-slate-100 dark:bg-zinc-800 flex items-center justify-center font-bold text-slate-600 dark:text-zinc-400">
                                        {{ $transaction->user->initials() }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900 dark:text-white">
                                            {{ $transaction->user->name }}</p>
                                        <p class="text-xs text-slate-500 font-mono">
                                            {{ $transaction->gateway_transaction_id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <p class="text-sm font-bold text-slate-800 dark:text-zinc-200">
                                    {{ $transaction->plan->name ?? 'N/A' }}</p>
                                <p class="text-xs text-indigo-600 dark:text-indigo-400 font-bold">
                                    ₦{{ number_format($transaction->amount) }}</p>
                            </td>
                            <td class="px-8 py-5">
                                @if ($transaction->receipt_path)
                                    <a href="{{ Storage::url($transaction->receipt_path) }}" target="_blank"
                                        class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-100 dark:bg-zinc-800 rounded-lg text-xs font-bold text-slate-600 dark:text-zinc-400 hover:bg-slate-200 dark:hover:bg-zinc-700 transition">
                                        <flux:icon name="magnifying-glass" class="size-3.5" />
                                        View Receipt
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400 italic">No receipt uploaded</span>
                                @endif
                            </td>
                            <td class="px-8 py-5">
                                <span
                                    class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest 
                                    {{ $transaction->status === 'pending' ? 'bg-amber-50 text-amber-600 dark:bg-amber-900/20' : '' }}
                                    {{ $transaction->status === 'successful' ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/20' : '' }}
                                    {{ $transaction->status === 'failed' ? 'bg-rose-50 text-rose-600 dark:bg-rose-900/20' : '' }}
                                ">
                                    {{ $transaction->status }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                @if ($transaction->status === 'pending')
                                    <div
                                        class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <flux:button variant="ghost" icon="check"
                                            wire:click="approveTransaction({{ $transaction->id }})"
                                            class="size-9 rounded-xl text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-900/20" />

                                        <flux:dropdown>
                                            <flux:button variant="ghost" icon="x-mark" size="sm"
                                                class="size-9 rounded-xl text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20" />
                                            <flux:menu class="w-64 p-4">
                                                <h4
                                                    class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">
                                                    Reason for Rejection</h4>
                                                <div class="space-y-3">
                                                    <flux:menu.item
                                                        wire:click="rejectTransaction({{ $transaction->id }}, 'Receipt is invalid or unreadable')"
                                                        class="rounded-lg">Invalid Receipt</flux:menu.item>
                                                    <flux:menu.item
                                                        wire:click="rejectTransaction({{ $transaction->id }}, 'Amount paid does not match plan price')"
                                                        class="rounded-lg">Incorrect Amount</flux:menu.item>
                                                    <flux:menu.item
                                                        wire:click="rejectTransaction({{ $transaction->id }}, 'Reference was not found in our bank records')"
                                                        class="rounded-lg">Not Found in Records</flux:menu.item>
                                                </div>
                                            </flux:menu>
                                        </flux:dropdown>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <flux:icon name="banknotes"
                                    class="size-12 text-slate-200 dark:text-zinc-800 mx-auto mb-4" />
                                <p class="text-slate-500">No bank transactions found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transactions->hasPages())
            <div class="p-6 bg-slate-50/50 dark:bg-zinc-950/30 border-t border-slate-100 dark:border-zinc-800">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
