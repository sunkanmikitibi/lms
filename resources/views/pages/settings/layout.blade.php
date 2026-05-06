<div class="flex flex-col md:flex-row items-start gap-12">
    <!-- Settings Sidebar -->
    <div class="w-full md:w-64 shrink-0">
        <nav class="space-y-1">
            <h3 class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">
                {{ __('Account Settings') }}</h3>

            <a href="{{ route('profile.edit') }}" wire:navigate
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('profile.edit') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-zinc-800' }}">
                <span class="material-icons text-sm">person</span>
                {{ __('Profile') }}
            </a>

            <a href="{{ route('user-password.edit') }}" wire:navigate
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('user-password.edit') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-zinc-800' }}">
                <span class="material-icons text-sm">lock</span>
                {{ __('Password') }}
            </a>

            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                <a href="{{ route('two-factor.show') }}" wire:navigate
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('two-factor.show') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-zinc-800' }}">
                    <span class="material-icons text-sm">security</span>
                    {{ __('Two-Factor Auth') }}
                </a>
            @endif

            <a href="{{ route('appearance.edit') }}" wire:navigate
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('appearance.edit') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-zinc-800' }}">
                <span class="material-icons text-sm">palette</span>
                {{ __('Appearance') }}
            </a>
        </nav>

        <div
            class="mt-12 p-6 bg-indigo-50 dark:bg-indigo-900/20 rounded-2xl border border-indigo-100 dark:border-indigo-800/30">
            <h4 class="text-xs font-bold text-indigo-600 mb-2 uppercase">{{ __('Need Help?') }}</h4>
            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                {{ __('Our support team is available 24/7 if you have questions about your account.') }}
            </p>
        </div>
    </div>

    <!-- Main Settings Content -->
    <div class="flex-1 w-full">
        <div
            class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm overflow-hidden">
            <div class="p-8 border-b border-slate-100 dark:border-zinc-800 bg-slate-50/50 dark:bg-zinc-800/30">
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $heading ?? '' }}</h2>
                <p class="text-slate-500 text-sm mt-1">{{ $subheading ?? '' }}</p>
            </div>

            <div class="p-8">
                <div class="w-full max-w-2xl">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</div>
