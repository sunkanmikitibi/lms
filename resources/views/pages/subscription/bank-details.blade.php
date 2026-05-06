<div class="max-w-2xl mx-auto p-8">
    <div class="text-center mb-8">
        <div
            class="w-16 h-16 bg-amber-100 dark:bg-amber-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
            <flux:icon name="banknotes" class="size-8 text-amber-600" />
        </div>
        <h1 class="text-2xl font-black text-slate-900 dark:text-white">Bank Transfer Details</h1>
        <p class="text-slate-500 mt-2">Complete your payment using the bank details below.</p>
    </div>

    @if ($transaction)
        <div
            class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm overflow-hidden">
            <!-- Amount -->
            <div
                class="p-6 bg-indigo-50 dark:bg-indigo-900/20 text-center border-b border-slate-200 dark:border-zinc-800">
                <p class="text-sm text-indigo-600 dark:text-indigo-400 font-bold mb-1">Amount to Pay</p>
                <p class="text-4xl font-black text-indigo-700 dark:text-indigo-300">
                    ₦{{ number_format($transaction->amount) }}</p>
                <p class="text-xs text-slate-500 mt-2">Reference: <span
                        class="font-mono font-bold text-slate-700 dark:text-zinc-300">{{ $reference }}</span></p>
            </div>

            <!-- Bank Details -->
            <div class="p-6 space-y-4">
                <h3 class="font-bold text-slate-900 dark:text-white mb-4">Transfer to this account:</h3>

                <div class="space-y-3">
                    <div class="flex justify-between items-center py-3 border-b border-slate-100 dark:border-zinc-800">
                        <span class="text-sm text-slate-500">Bank Name</span>
                        <span class="font-bold text-slate-900 dark:text-white">First Bank of Nigeria</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-slate-100 dark:border-zinc-800">
                        <span class="text-sm text-slate-500">Account Number</span>
                        <span
                            class="font-mono font-bold text-slate-900 dark:text-white text-lg tracking-wider">0123456789</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-slate-100 dark:border-zinc-800">
                        <span class="text-sm text-slate-500">Account Name</span>
                        <span class="font-bold text-slate-900 dark:text-white">EduLearn Pro Ltd</span>
                    </div>
                </div>
            </div>

            <!-- Instructions -->
            <div class="p-6 bg-amber-50 dark:bg-amber-900/10 border-t border-slate-200 dark:border-zinc-800">
                <h4 class="font-bold text-amber-800 dark:text-amber-400 text-sm mb-2">Important Instructions</h4>
                <ul class="space-y-1 text-sm text-amber-700 dark:text-amber-400/80">
                    <li>• Use <span class="font-mono font-bold text-black dark:text-white">{{ $reference }}</span> as
                        your payment reference</li>
                    <li>• Payment will be confirmed within 24 hours</li>
                    <li>• Contact support if payment isn't confirmed after 24 hours</li>
                </ul>
            </div>

            <!-- Receipt Upload -->
            @if ($transaction->status !== 'successful')
                <div class="p-6 border-t border-slate-100 dark:border-zinc-800 bg-slate-50/50 dark:bg-zinc-950/20">
                    <h3 class="font-bold text-slate-900 dark:text-white mb-4">Proof of Payment</h3>

                    @if ($transaction->receipt_path)
                        <div
                            class="mb-6 p-4 bg-indigo-50 dark:bg-indigo-900/10 rounded-xl border border-indigo-100 dark:border-indigo-900/30 flex items-center gap-4">
                            <div class="size-12 bg-indigo-600 rounded-lg flex items-center justify-center text-white">
                                <flux:icon name="document-check" class="size-6" />
                            </div>
                            <div>
                                <p class="text-sm font-bold text-indigo-700 dark:text-indigo-300">Receipt Uploaded</p>
                                <p class="text-xs text-indigo-600 dark:text-indigo-400">Waiting for admin
                                    verification...</p>
                            </div>
                        </div>

                        @if ($transaction->admin_notes)
                            <div
                                class="mb-6 p-4 bg-rose-50 dark:bg-rose-900/10 rounded-xl border border-rose-100 dark:border-rose-900/30">
                                <p class="text-xs font-bold text-rose-600 uppercase tracking-wider mb-1">Feedback from
                                    Admin</p>
                                <p class="text-sm text-rose-700 dark:text-rose-300">{{ $transaction->admin_notes }}</p>
                            </div>
                        @endif

                        <flux:button variant="ghost" class="w-full text-xs text-slate-500 hover:text-indigo-600"
                            wire:click="$set('receipt', null)">
                            Replace Receipt
                        </flux:button>
                    @else
                        <div class="space-y-4">
                            <p class="text-xs text-slate-500 mb-2">Please upload a screenshot or photo of your payment
                                receipt to speed up verification.</p>

                            <div class="relative group">
                                <input type="file" wire:model="receipt"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div
                                    class="p-8 border-2 border-dashed border-slate-200 dark:border-zinc-800 rounded-2xl flex flex-col items-center justify-center group-hover:border-indigo-500 group-hover:bg-indigo-50/5 dark:group-hover:bg-indigo-500/5 transition-all">
                                    <flux:icon name="cloud-arrow-up"
                                        class="size-8 text-slate-400 group-hover:text-indigo-500 mb-2" />
                                    <p class="text-sm font-medium text-slate-600 dark:text-zinc-400">
                                        {{ $receipt ? $receipt->getClientOriginalName() : 'Click or drag receipt here' }}
                                    </p>
                                    <p class="text-[10px] text-slate-400 mt-1 uppercase tracking-widest font-bold">Max
                                        size: 5MB (JPG, PNG)</p>
                                </div>
                            </div>

                            @error('receipt')
                                <span class="text-xs text-red-500">{{ $message }}</span>
                            @enderror

                            @if ($receipt)
                                <flux:button variant="primary" wire:click="uploadReceipt"
                                    class="w-full rounded-xl py-3 font-bold" wire:loading.attr="disabled">
                                    <span wire:loading.class="hidden">Submit Proof</span>
                                    <span wire:loading>Uploading...</span>
                                </flux:button>
                            @endif
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @else
        <div
            class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 p-12 text-center">
            <flux:icon name="exclamation-triangle" class="size-12 text-slate-300 mx-auto mb-4" />
            <h3 class="font-bold text-slate-900 dark:text-white mb-2">Transaction Not Found</h3>
            <p class="text-slate-500 text-sm">The payment reference could not be found. Please check your reference and
                try again.</p>
        </div>
    @endif

    <div class="text-center mt-8">
        <a href="{{ route('student.dashboard') }}"
            class="text-sm font-bold text-indigo-600 hover:text-indigo-700 transition">
            ← Back to Dashboard
        </a>
    </div>
</div>
