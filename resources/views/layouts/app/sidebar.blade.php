<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-slate-50 dark:bg-zinc-950 text-slate-900 dark:text-slate-100 antialiased font-sans">
    <flux:sidebar sticky collapsible="mobile"
        class="border-e border-slate-200 bg-white dark:border-slate-800 dark:bg-zinc-900 shadow-sm transition-all duration-300">
        <flux:sidebar.header class="p-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div
                    class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center shadow-lg shadow-indigo-600/20 group-hover:scale-110 transition-transform">
                    <span class="material-icons text-white text-sm">school</span>
                </div>
                <span
                    class="font-bold text-xl tracking-tight text-slate-900 dark:text-white uppercase tracking-tighter">EduLearn</span>
            </a>

            <div class="hidden lg:block">
                <livewire:layouts.notification-center />
            </div>

            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <flux:sidebar.nav class="px-4 space-y-1">
            <flux:sidebar.group :heading="__('Platform')" class="grid gap-1">
                <flux:sidebar.item icon="home" :href="url('/dashboard')" :current="request()->routeIs('*.dashboard')"
                    wire:navigate class="rounded-xl font-medium">
                    {{ __('Dashboard') }}
                </flux:sidebar.item>

                <flux:sidebar.item icon="academic-cap" :href="route('courses.index')"
                    :current="request()->routeIs('courses.index')" wire:navigate class="rounded-xl font-medium">
                    {{ __('Explore Courses') }}
                </flux:sidebar.item>
            </flux:sidebar.group>

            @auth
                @if (auth()->user()->isAdmin())
                    <flux:sidebar.group heading="Admin Control" class="grid gap-1">
                        <flux:sidebar.item icon="shield-check" :href="route('admin.dashboard')"
                            :current="request()->routeIs('admin.dashboard')" wire:navigate class="rounded-xl font-medium">
                            {{ __('Admin Dashboard') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="users" :href="route('admin.users')"
                            :current="request()->routeIs('admin.users')" wire:navigate class="rounded-xl font-medium">
                            {{ __('Manage Users') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="check-badge" :href="route('admin.approvals')"
                            :current="request()->routeIs('admin.approvals')" wire:navigate class="rounded-xl font-medium">
                            {{ __('Course Approvals') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="cog-6-tooth" :href="route('admin.settings')"
                            :current="request()->routeIs('admin.settings')" wire:navigate class="rounded-xl font-medium">
                            {{ __('Platform Settings') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="chart-bar" :href="route('admin.analytics')"
                            :current="request()->routeIs('admin.analytics')" wire:navigate class="rounded-xl font-medium">
                            {{ __('Platform Analytics') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="finger-print" :href="route('admin.roles')"
                            :current="request()->routeIs('admin.roles')" wire:navigate class="rounded-xl font-medium">
                            {{ __('Roles Management') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="key" :href="route('admin.permissions')"
                            :current="request()->routeIs('admin.permissions')" wire:navigate
                            class="rounded-xl font-medium">
                            {{ __('Permissions List') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="banknotes" :href="route('admin.transactions')"
                            :current="request()->routeIs('admin.transactions')" wire:navigate
                            class="rounded-xl font-medium">
                            {{ __('Bank Transactions') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="wallet" :href="route('admin.withdrawals')"
                            :current="request()->routeIs('admin.withdrawals')" wire:navigate
                            class="rounded-xl font-medium">
                            {{ __('Withdrawal Requests') }}
                        </flux:sidebar.item>
                        <livewire:layouts.messages-badge />
                    </flux:sidebar.group>
                @endif

                @if (auth()->user()->isInstructor())
                    <flux:sidebar.group heading="Teaching" class="grid gap-1">
                        <flux:sidebar.item icon="cog-8-tooth" :href="route('instructor.dashboard')"
                            :current="request()->routeIs('instructor.dashboard')" wire:navigate
                            class="rounded-xl font-medium">
                            {{ __('Dashboard') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="chart-bar" :href="route('instructor.analytics')"
                            :current="request()->routeIs('instructor.analytics')" wire:navigate
                            class="rounded-xl font-medium">
                            {{ __('Analytics') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="academic-cap" :href="route('instructor.courses')"
                            :current="request()->routeIs('instructor.courses')" wire:navigate
                            class="rounded-xl font-medium">
                            {{ __('Instructor Hub') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="wallet" :href="route('instructor.withdrawals')"
                            :current="request()->routeIs('instructor.withdrawals')" wire:navigate
                            class="rounded-xl font-medium">
                            {{ __('Withdrawals') }}
                        </flux:sidebar.item>
                        <livewire:layouts.messages-badge />
                    </flux:sidebar.group>
                @endif

                @if (auth()->user()->isStudent())
                    <flux:sidebar.group heading="Learning" class="grid gap-1">
                        <flux:sidebar.item icon="book-open" :href="route('student.my-courses')"
                            :current="request()->routeIs('student.my-courses')" wire:navigate
                            class="rounded-xl font-medium">
                            {{ __('My Learning') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="academic-cap" :href="route('student.certificates')"
                            :current="request()->routeIs('student.certificates')" wire:navigate
                            class="rounded-xl font-medium">
                            {{ __('My Certificates') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="magnifying-glass" :href="route('student.courses')"
                            :current="request()->routeIs('student.courses')" wire:navigate class="rounded-xl font-medium">
                            {{ __('Course Catalog') }}
                        </flux:sidebar.item>
                        <livewire:layouts.messages-badge />
                    </flux:sidebar.group>
                @endif
            @endauth
        </flux:sidebar.nav>

        <flux:spacer />

        <flux:sidebar.nav>
            <flux:sidebar.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit"
                target="_blank">
                {{ __('Repository') }}
            </flux:sidebar.item>

            <flux:sidebar.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire"
                target="_blank">
                {{ __('Documentation') }}
            </flux:sidebar.item>
        </flux:sidebar.nav>

        @auth
            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        @endauth
    </flux:sidebar>


    <!-- Mobile User Menu -->
    @auth
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <livewire:layouts.notification-center />

            <flux:dropdown position="top" align="end">
                <flux:profile :initials="auth()->user()->initials()" icon-trailing="chevron-down" />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer" data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>
    @else
        <flux:header class="lg:hidden border-b border-zinc-200 dark:border-zinc-700">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
            <flux:spacer />
            <a href="{{ route('login') }}" class="text-sm font-medium text-zinc-700 dark:text-zinc-300 mr-4">Log in</a>
            <a href="{{ route('register') }}" class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Register</a>
        </flux:header>
    @endauth

    {{ $slot }}

    @fluxScripts
</body>

</html>
