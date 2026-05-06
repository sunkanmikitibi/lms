<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">{{ __('Complete your subscription') }}</h1>
        <p class="text-slate-500 mt-2">{{ __('You are subscribing to the') }} <span
                class="font-bold text-indigo-600">{{ $plan->name }}</span> {{ __('plan') }}.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Order Summary -->
        <div class="md:col-span-1 order-2 md:order-1">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sticky top-8">
                <h3 class="text-lg font-bold text-slate-900 mb-4">{{ __('Order Summary') }}</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                        <span class="text-slate-500">{{ $plan->name }}</span>
                        <span class="font-bold text-slate-900">₦{{ number_format($plan->price) }}</span>
                    </div>
                    <div class="flex justify-between items-center pt-2">
                        <span class="text-lg font-bold text-slate-900">{{ __('Total') }}</span>
                        <span class="text-2xl font-black text-indigo-600">₦{{ number_format($plan->price) }}</span>
                    </div>
                    <p class="text-xs text-slate-400 mt-4 italic">
                        {{ __('Subscription will be') }} {{ $plan->interval }}
                        {{ __('and can be cancelled at any time.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Payment Method Selection -->
        <div class="md:col-span-2 order-1 md:order-2">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-slate-100">
                    <h2 class="text-xl font-bold text-slate-900">{{ __('Select Payment Method') }}</h2>
                    <p class="text-slate-500 text-sm mt-1">{{ __('Choose the most convenient way for you to pay.') }}
                    </p>
                </div>

                <div class="p-8 space-y-4">
                    @if (session()->has('error'))
                        <div class="p-4 bg-red-50 text-red-700 text-sm rounded-2xl mb-6">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Paystack -->
                        <label
                            class="relative flex items-center p-4 cursor-pointer rounded-2xl border-2 transition-all {{ $paymentMethod === 'paystack' ? 'border-indigo-600 bg-indigo-50/30' : 'border-slate-100 hover:border-slate-200' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="paystack" class="sr-only">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center">
                                    <span class="material-icons text-emerald-500">payments</span>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900">{{ __('Paystack') }}</p>
                                    <p class="text-xs text-slate-500">{{ __('Cards, Bank, USSD') }}</p>
                                </div>
                            </div>
                            @if ($paymentMethod === 'paystack')
                                <span class="absolute top-4 right-4 text-indigo-600"><span
                                        class="material-icons text-sm">check_circle</span></span>
                            @endif
                        </label>

                        <!-- Stripe -->
                        <label
                            class="relative flex items-center p-4 cursor-pointer rounded-2xl border-2 transition-all {{ $paymentMethod === 'stripe' ? 'border-indigo-600 bg-indigo-50/30' : 'border-slate-100 hover:border-slate-200' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="stripe" class="sr-only">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center">
                                    <span class="material-icons text-indigo-500">credit_card</span>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900">{{ __('Stripe') }}</p>
                                    <p class="text-xs text-slate-500">{{ __('Global payments') }}</p>
                                </div>
                            </div>
                            @if ($paymentMethod === 'stripe')
                                <span class="absolute top-4 right-4 text-indigo-600"><span
                                        class="material-icons text-sm">check_circle</span></span>
                            @endif
                        </label>

                        <!-- PayPal -->
                        <label
                            class="relative flex items-center p-4 cursor-pointer rounded-2xl border-2 transition-all {{ $paymentMethod === 'paypal' ? 'border-indigo-600 bg-indigo-50/30' : 'border-slate-100 hover:border-slate-200' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="paypal" class="sr-only">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center">
                                    <span class="material-icons text-blue-600">account_balance_wallet</span>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900">{{ __('PayPal') }}</p>
                                    <p class="text-xs text-slate-500">{{ __('Fast & secure') }}</p>
                                </div>
                            </div>
                            @if ($paymentMethod === 'paypal')
                                <span class="absolute top-4 right-4 text-indigo-600"><span
                                        class="material-icons text-sm">check_circle</span></span>
                            @endif
                        </label>

                        <!-- Bank Transfer -->
                        <label
                            class="relative flex items-center p-4 cursor-pointer rounded-2xl border-2 transition-all {{ $paymentMethod === 'bank_transfer' ? 'border-indigo-600 bg-indigo-50/30' : 'border-slate-100 hover:border-slate-200' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="bank_transfer" class="sr-only">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center">
                                    <span class="material-icons text-slate-600">account_balance</span>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900">{{ __('Bank Transfer') }}</p>
                                    <p class="text-xs text-slate-500">{{ __('Manual verification') }}</p>
                                </div>
                            </div>
                            @if ($paymentMethod === 'bank_transfer')
                                <span class="absolute top-4 right-4 text-indigo-600"><span
                                        class="material-icons text-sm">check_circle</span></span>
                            @endif
                        </label>
                    </div>

                    <div class="pt-8">
                        <button wire:click="processPayment" wire:loading.attr="disabled"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 px-8 rounded-2xl shadow-xl shadow-indigo-600/20 active:scale-[0.98] transition-all flex items-center justify-center gap-3">
                            <span wire:loading.remove>{{ __('Confirm & Pay') }}</span>
                            <span wire:loading class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                {{ __('Processing...') }}
                            </span>
                        </button>
                        <p class="text-center text-xs text-slate-400 mt-4">
                            {{ __('By clicking "Confirm & Pay", you agree to our Terms of Service.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
