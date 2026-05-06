<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' — EduLearn Pro' : 'EduLearn Pro — Online Learning Platform' }}</title>
    <meta name="description"
        content="{{ $metaDescription ?? 'EduLearn Pro is a premium online learning platform offering expert-led courses, certificates, and community-driven education for all skill levels.' }}">
    <meta name="keywords" content="online courses, e-learning, education, certificates, skill development, EduLearn Pro">
    <meta name="author" content="EduLearn Pro">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'EduLearn Pro' }}">
    <meta property="og:description"
        content="{{ $metaDescription ?? 'EduLearn Pro is a premium online learning platform offering expert-led courses, certificates, and community-driven education.' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="EduLearn Pro">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'EduLearn Pro' }}">
    <meta name="twitter:description"
        content="{{ $metaDescription ?? 'EduLearn Pro is a premium online learning platform offering expert-led courses, certificates, and community-driven education.' }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="min-h-screen bg-slate-50 dark:bg-zinc-950 text-slate-900 dark:text-slate-100 antialiased font-sans">
    <!-- Sticky Navigation Bar -->
    <header
        class="sticky top-0 z-50 flex items-center justify-between whitespace-nowrap border-b border-solid border-slate-200 bg-white/80 backdrop-blur-md px-6 md:px-20 py-4 dark:bg-zinc-950/80 dark:border-slate-800">
        <div class="flex items-center gap-4 text-indigo-600">
            <a href="{{ route('home') }}" class="flex items-center gap-4">
                <div class="size-8">
                    <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd"
                            d="M47.2426 24L24 47.2426L0.757355 24L24 0.757355L47.2426 24ZM12.2426 21H35.7574L24 9.24264L12.2426 21Z"
                            fill="currentColor" fill-rule="evenodd"></path>
                    </svg>
                </div>
                <h2 class="text-slate-900 dark:text-white text-xl font-bold leading-tight tracking-tight">EduLearn Pro
                </h2>
            </a>
        </div>
        <div class="hidden md:flex flex-1 justify-end gap-8">
            <div class="flex items-center gap-9">
                <a class="{{ request()->routeIs('home') ? 'text-indigo-600 font-bold border-b-2 border-indigo-600' : 'text-slate-600 dark:text-slate-300 text-sm font-medium hover:text-indigo-600 transition-colors' }}"
                    href="{{ route('home') }}">Home</a>
                <a class="{{ request()->routeIs('features') ? 'text-indigo-600 font-bold border-b-2 border-indigo-600' : 'text-slate-600 dark:text-slate-300 text-sm font-medium hover:text-indigo-600 transition-colors' }}"
                    href="{{ route('features') }}">Features</a>
                <a class="{{ request()->routeIs('courses.index') ? 'text-indigo-600 font-bold border-b-2 border-indigo-600' : 'text-slate-600 dark:text-slate-300 text-sm font-medium hover:text-indigo-600 transition-colors' }}"
                    href="{{ route('courses.index') }}">Courses</a>
                <a class="{{ request()->routeIs('pricing') ? 'text-indigo-600 font-bold border-b-2 border-indigo-600' : 'text-slate-600 dark:text-slate-300 text-sm font-medium hover:text-indigo-600 transition-colors' }}"
                    href="{{ route('pricing') }}">Pricing</a>
                <a class="{{ request()->routeIs('about') ? 'text-indigo-600 font-bold border-b-2 border-indigo-600' : 'text-slate-600 dark:text-slate-300 text-sm font-medium hover:text-indigo-600 transition-colors' }}"
                    href="{{ route('about') }}">About</a>
            </div>
            <div class="flex gap-4">
                @auth
                    @if (Auth::user()->hasRole('admin'))
                        <a href="{{ route('admin.dashboard') }}"
                            class="flex min-w-[100px] cursor-pointer items-center justify-center rounded-lg h-10 px-4 bg-indigo-600 text-white text-sm font-bold shadow-sm hover:bg-indigo-700 transition-all">
                            Dashboard
                        </a>
                    @elseif (Auth::user()->hasRole('instructor'))
                        <a href="{{ route('instructor.dashboard') }}"
                            class="flex min-w-[100px] cursor-pointer items-center justify-center rounded-lg h-10 px-4 bg-indigo-600 text-white text-sm font-bold shadow-sm hover:bg-indigo-700 transition-all">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('student.dashboard') }}"
                            class="flex min-w-[100px] cursor-pointer items-center justify-center rounded-lg h-10 px-4 bg-indigo-600 text-white text-sm font-bold shadow-sm hover:bg-indigo-700 transition-all">
                            Dashboard
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                        class="flex items-center text-sm font-bold text-slate-700 dark:text-slate-300 hover:text-indigo-600">Log
                        in</a>
                    <a href="{{ route('register') }}"
                        class="flex min-w-[100px] cursor-pointer items-center justify-center rounded-lg h-10 px-4 bg-indigo-600 text-white text-sm font-bold shadow-sm hover:bg-indigo-700 transition-all">
                        Get Started
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="w-full border-t border-slate-200 dark:border-slate-800 py-12 px-6 bg-white dark:bg-zinc-950">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start gap-12">
            <div class="max-w-xs">
                <div class="flex items-center gap-2 text-indigo-600 mb-4">
                    <div class="size-6">
                        <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <path clip-rule="evenodd"
                                d="M47.2426 24L24 47.2426L0.757355 24L24 0.757355L47.2426 24ZM12.2426 21H35.7574L24 9.24264L12.2426 21Z"
                                fill="currentColor" fill-rule="evenodd"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-slate-900 dark:text-white">EduLearn Pro</span>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed">The world's most advanced platform for self-paced
                    learning and skill acquisition.</p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-12">
                <div>
                    <h5 class="font-bold text-sm mb-4">Product</h5>
                    <ul class="space-y-2 text-sm text-slate-500">
                        <li><a class="hover:text-indigo-600" href="{{ route('features') }}">Features</a></li>
                        <li><a class="hover:text-indigo-600" href="{{ route('courses.index') }}">Courses</a></li>
                        <li><a class="hover:text-indigo-600" href="{{ route('pricing') }}">Pricing</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold text-sm mb-4">Company</h5>
                    <ul class="space-y-2 text-sm text-slate-500">
                        <li><a class="hover:text-indigo-600" href="{{ route('about') }}">About</a></li>
                        <li><a class="hover:text-indigo-600" href="#">Blog</a></li>
                        <li><a class="hover:text-indigo-600" href="#">Careers</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold text-sm mb-4">Support</h5>
                    <ul class="space-y-2 text-sm text-slate-500">
                        <li><a class="hover:text-indigo-600" href="#">Help Center</a></li>
                        <li><a class="hover:text-indigo-600" href="#">Contact Us</a></li>
                        <li><a class="hover:text-indigo-600" href="#">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div
            class="max-w-7xl mx-auto mt-12 pt-8 border-t border-slate-100 dark:border-slate-800 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slate-400">
            <p>© {{ date('Y') }} EduLearn Pro Inc. All rights reserved.</p>
            <div class="flex gap-6">
                <a class="hover:text-indigo-600" href="#">Privacy Policy</a>
                <a class="hover:text-indigo-600" href="#">Terms of Service</a>
                <a class="hover:text-indigo-600" href="#">Cookie Settings</a>
            </div>
        </div>
    </footer>

    @fluxScripts
</body>

</html>
