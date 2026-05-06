<div class="flex h-auto min-h-screen w-full flex-col overflow-x-hidden">
    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-6 py-16 md:py-24 text-center">
        <h1 class="text-slate-900 dark:text-white text-4xl md:text-6xl font-black mb-6">Simple, Transparent <span
                class="text-indigo-600">Pricing</span></h1>
        <p class="text-lg md:text-xl text-slate-600 dark:text-slate-400 mb-10 max-w-2xl mx-auto">
            Choose the right plan for your individual goals or your entire institution. Transparent pricing with no
            hidden fees.
        </p>

        <!-- Billing Toggle -->
        <div class="flex items-center justify-center gap-4 mb-12">
            <span class="text-sm font-semibold text-slate-600 dark:text-slate-400">Monthly</span>
            <button class="relative w-14 h-7 bg-indigo-100 dark:bg-indigo-900/30 rounded-full p-1 transition-colors">
                <div class="translate-x-7 w-5 h-5 bg-indigo-600 rounded-full shadow-sm transition-transform"></div>
            </button>
            <span class="text-sm font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                Annual <span
                    class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-[10px] uppercase tracking-wider font-bold px-2 py-0.5 rounded-full">Save
                    20%</span>
            </span>
        </div>

        <!-- Pricing Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-24 px-4">
            @foreach ($plans as $plan)
                <div
                    class="flex flex-col p-8 bg-white dark:bg-zinc-900 border {{ $plan->slug === 'standard-plan' ? 'border-2 border-indigo-600 scale-105 z-10 shadow-2xl ring-4 ring-indigo-600/5' : 'border-slate-200 dark:border-zinc-800 shadow-xl' }} rounded-3xl transition-all duration-300 text-left relative hover:shadow-2xl">
                    @if ($plan->slug === 'standard-plan')
                        <div
                            class="absolute -top-4 left-1/2 -translate-x-1/2 bg-indigo-600 text-white text-[10px] font-black uppercase tracking-[0.2em] px-4 py-1.5 rounded-full shadow-lg">
                            Most Popular
                        </div>
                    @endif
                    <div class="mb-8">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white">{{ $plan->name }}</h3>
                            @if ($plan->slug === 'premium-plan')
                                <span
                                    class="bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 text-[10px] uppercase font-bold px-2 py-0.5 rounded-md">V.I.P</span>
                            @endif
                        </div>
                        <p class="text-slate-500 dark:text-slate-400 text-sm mb-8 leading-relaxed">
                            {{ $plan->description }}</p>
                        <div class="flex items-baseline gap-1">
                            <span
                                class="text-5xl font-black text-slate-900 dark:text-white tracking-tight">₦{{ number_format($plan->price) }}</span>
                            <span class="text-slate-500 font-medium">/{{ $plan->interval }}</span>
                        </div>
                    </div>

                    <div class="h-px bg-slate-100 dark:bg-zinc-800 w-full mb-8"></div>

                    <ul class="space-y-4 mb-10 flex-grow">
                        @foreach ($plan->features as $feature)
                            <li class="flex items-start gap-3 text-sm text-slate-600 dark:text-slate-300">
                                <span
                                    class="material-symbols-outlined text-indigo-600 text-lg mt-0.5">check_circle</span>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('subscription.checkout', ['plan_slug' => $plan->slug]) }}"
                        class="w-full py-4 px-6 {{ $plan->slug === 'standard-plan' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30 ring-2 ring-indigo-600 ring-offset-2 dark:ring-offset-zinc-900' : 'bg-slate-900 dark:bg-white text-white dark:text-slate-900' }} font-bold rounded-2xl hover:opacity-90 active:scale-[0.98] transition-all text-center">
                        {{ $plan->slug === 'basic-plan' ? 'Get Started' : ($plan->slug === 'standard-plan' ? 'Upgrade Now' : 'Go Premium') }}
                    </a>
                </div>
            @endforeach

            @if (count($plans) === 0)
                <div class="col-span-full py-12 text-center text-slate-500">
                    No active plans found. Please check back later.
                </div>
            @endif
        </div>
    </section>

    <!-- Comparison Table -->
    <section class="py-24 px-4 bg-white dark:bg-zinc-950">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Compare Plans</h2>
                <p class="text-slate-600 dark:text-slate-400">Everything you need to know about our learning experience
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-zinc-800">
                            <th
                                class="py-6 px-4 text-left font-bold text-slate-900 dark:text-white bg-white dark:bg-zinc-950 sticky left-0 z-20">
                                Features</th>
                            @foreach ($plans as $plan)
                                <th
                                    class="py-6 px-4 text-center font-bold {{ $plan->slug === 'standard-plan' ? 'text-indigo-600' : 'text-slate-900 dark:text-white' }}">
                                    {{ str_replace(' Plan', '', $plan->name) }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-zinc-800/50">
                        <tr>
                            <td
                                class="py-5 px-4 text-sm font-medium text-slate-700 dark:text-slate-300 sticky left-0 bg-white dark:bg-zinc-950">
                                Project Library</td>
                            <td class="py-5 px-4 text-center text-sm">50+ Core Projects</td>
                            <td class="py-5 px-4 text-center text-sm font-bold text-indigo-600">200+ Masterclass</td>
                            <td class="py-5 px-4 text-center text-sm">Unlimited Access</td>
                        </tr>
                        <tr>
                            <td
                                class="py-5 px-4 text-sm font-medium text-slate-700 dark:text-slate-300 sticky left-0 bg-white dark:bg-zinc-950">
                                Assets & Resources</td>
                            <td class="py-5 px-4 text-center text-sm">Essential Kit</td>
                            <td class="py-5 px-4 text-center text-sm"><span
                                    class="material-symbols-outlined text-indigo-600">check_circle</span> Pro Assets
                            </td>
                            <td class="py-5 px-4 text-center text-sm"><span
                                    class="material-symbols-outlined text-indigo-600">check_circle</span> V.I.P Bundle
                            </td>
                        </tr>
                        <tr>
                            <td
                                class="py-5 px-4 text-sm font-medium text-slate-700 dark:text-slate-300 sticky left-0 bg-white dark:bg-zinc-950">
                                Expert Mentorship</td>
                            <td class="py-5 px-4 text-center text-sm"><span
                                    class="material-symbols-outlined text-slate-300 dark:text-zinc-700">remove</span>
                            </td>
                            <td class="py-5 px-4 text-center text-sm">Community Review</td>
                            <td class="py-5 px-4 text-center text-sm font-bold text-indigo-600">1-on-1 Support</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
