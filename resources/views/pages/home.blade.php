<div class="bg-white dark:bg-zinc-950">
    <!-- Hero Section -->
    <section class="relative pt-20 pb-32 overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-wrap items-center -mx-4">
                <div class="w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
                    <div class="max-w-xl">
                        <span
                            class="inline-block py-1 px-3 mb-4 text-xs font-semibold text-indigo-600 bg-indigo-50 dark:bg-indigo-900/30 dark:text-indigo-400 rounded-full uppercase tracking-wider">
                            Empower Your Future
                        </span>
                        <h1 class="text-5xl md:text-6xl font-extrabold text-zinc-900 dark:text-white leading-tight mb-6">
                            Master New Skills with <span
                                class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-600">EduLearn
                                Pro</span>
                        </h1>
                        <p class="text-lg text-zinc-600 dark:text-zinc-400 mb-10 leading-relaxed">
                            Access over 5,000+ courses from world-class experts. Learn anything, anywhere, at your own
                            pace. Start your journey today and join over 10 million students worldwide.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('courses.index') }}"
                                class="inline-flex items-center justify-center px-8 py-4 font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition duration-200 shadow-lg shadow-indigo-600/20">
                                Explore Courses
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </a>
                            <a href="{{ route('pricing') }}"
                                class="inline-flex items-center justify-center px-8 py-4 font-bold text-zinc-900 dark:text-white border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-900 rounded-xl transition duration-200">
                                View Pricing
                            </a>
                        </div>
                        <div class="mt-12 flex items-center gap-6">
                            <div class="flex -space-x-3">
                                @foreach ([1, 2, 3, 4] as $i)
                                    <div
                                        class="w-10 h-10 rounded-full border-2 border-white dark:border-zinc-950 bg-zinc-200 dark:bg-zinc-800">
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400">
                                <span class="font-bold text-zinc-900 dark:text-white">100k+</span> students already
                                joined
                            </p>
                        </div>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 px-4">
                    <div class="relative max-w-lg mx-auto">
                        <div
                            class="absolute top-0 -left-4 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob">
                        </div>
                        <div
                            class="absolute top-0 -right-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000">
                        </div>
                        <div
                            class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000">
                        </div>
                        <div
                            class="relative bg-white dark:bg-zinc-900 rounded-3xl shadow-2xl overflow-hidden border border-zinc-100 dark:border-zinc-800">
                            <div class="p-8">
                                <div class="flex items-center justify-between mb-8">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-bold text-xl">
                                            A
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-zinc-900 dark:text-white">Analytics Course</h3>
                                            <p class="text-xs text-zinc-500">12 Lessons • 4.5h</p>
                                        </div>
                                    </div>
                                    <span class="text-lg font-bold text-indigo-600">₦4,900</span>
                                </div>
                                <div class="space-y-4">
                                    <div class="h-2 bg-zinc-100 dark:bg-zinc-800 rounded-full overflow-hidden">
                                        <div class="w-2/3 h-full bg-indigo-600"></div>
                                    </div>
                                    <div class="flex justify-between text-xs font-semibold text-zinc-400">
                                        <span>Progress</span>
                                        <span>65%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-zinc-50 dark:bg-zinc-800/50 p-6 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                        </path>
                                    </svg>
                                    <span class="text-sm font-bold text-zinc-900 dark:text-white">4.9 (12k
                                        Reviews)</span>
                                </div>
                                <button
                                    class="px-4 py-2 bg-white dark:bg-zinc-900 rounded-lg text-xs font-bold border border-zinc-200 dark:border-zinc-700 shadow-sm">Preview
                                    Course</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-24 bg-zinc-50 dark:bg-zinc-900/50">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div class="max-w-xl">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-zinc-900 dark:text-white mb-4">Top Categories
                    </h2>
                    <p class="text-lg text-zinc-600 dark:text-zinc-400">Explore our most popular study areas and find
                        the perfect path for your career growth.</p>
                </div>
                <a href="#" class="inline-flex items-center text-indigo-600 font-bold hover:gap-2 transition-all">
                    All Categories
                    <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($categories as $category)
                    <a href="#"
                        class="group p-8 bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-100 dark:border-zinc-800 hover:border-indigo-600 dark:hover:border-indigo-600 transition duration-300 shadow-sm hover:shadow-xl">
                        <div
                            class="w-14 h-14 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center text-indigo-600 dark:text-indigo-400 mb-6 group-hover:bg-indigo-600 group-hover:text-white transition duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-zinc-900 dark:text-white mb-2">{{ $category->name }}</h3>
                        <p class="text-sm text-zinc-500">{{ $category->courses_count }} Courses</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Courses Section -->
    <section id="featured-courses" class="py-24">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div class="max-w-xl">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-zinc-900 dark:text-white mb-4">Featured Courses
                    </h2>
                    <p class="text-lg text-zinc-600 dark:text-zinc-400">Our picked selection of top courses based on
                        popularity and content quality.</p>
                </div>
                <div class="hidden md:flex gap-2">
                    <button
                        class="p-3 rounded-full border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-900 transition"><svg
                            class="w-5 h-5 text-zinc-600 dark:text-zinc-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg></button>
                    <button
                        class="p-3 rounded-full border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-900 transition"><svg
                            class="w-5 h-5 text-zinc-600 dark:text-zinc-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg></button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($courses as $course)
                    <div
                        class="group flex flex-col bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-100 dark:border-zinc-800 overflow-hidden hover:shadow-2xl transition duration-300">
                        <div class="relative h-60 overflow-hidden">
                            @if ($course->thumbnail)
                                <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            @else
                                <div
                                    class="w-full h-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-zinc-300 dark:text-zinc-700" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4 flex gap-2">
                                <span
                                    class="px-3 py-1 bg-white/90 dark:bg-zinc-900/90 backdrop-blur-sm rounded-full text-xs font-bold text-indigo-600 shadow-sm">
                                    {{ $course->category->name ?? 'Course' }}
                                </span>
                            </div>
                            <div
                                class="absolute bottom-4 right-4 translate-y-12 group-hover:translate-y-0 transition duration-300">
                                <a href="{{ route('courses.show', $course) }}"
                                    class="p-3 bg-indigo-600 text-white rounded-xl shadow-lg shadow-indigo-600/30 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        <div class="p-8 flex flex-col flex-1">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-1">
                                    @foreach ([1, 2, 3, 4, 5] as $star)
                                        <svg class="w-4 h-4 {{ $star <= $course->averageRating() ? 'text-yellow-400' : 'text-zinc-300 dark:text-zinc-600' }}"
                                            fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                            </path>
                                        </svg>
                                    @endforeach
                                    <span
                                        class="text-xs font-bold text-zinc-500 ml-1">({{ $course->averageRating() }})</span>
                                </div>
                                <span
                                    class="text-sm font-bold text-zinc-400 uppercase tracking-widest">{{ $course->level ?? 'Mixed' }}</span>
                            </div>
                            <h3
                                class="text-xl font-extrabold text-zinc-900 dark:text-white mb-3 line-clamp-2 leading-tight">
                                <a href="{{ route('courses.show', $course) }}"
                                    class="hover:text-indigo-600 transition">{{ $course->title }}</a>
                            </h3>
                            <p class="text-zinc-500 dark:text-zinc-400 text-sm mb-6 line-clamp-2">
                                {{ $course->description }}
                            </p>
                            <div
                                class="mt-auto pt-6 border-t border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded-full flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-bold text-xs">
                                        {{ substr($course->instructor->name ?? 'U', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-zinc-900 dark:text-white">
                                            {{ $course->instructor->name }}</p>
                                        <p class="text-[10px] text-zinc-500">{{ $course->sections_count ?? 0 }}
                                            Lessons</p>
                                    </div>
                                </div>
                                <div class="text-lg font-black text-indigo-600">
                                    {{ $course->price > 0 ? '₦' . number_format($course->price) : 'Free' }}
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full py-20 text-center bg-zinc-50 dark:bg-zinc-900/50 rounded-3xl border-2 border-dashed border-zinc-200 dark:border-zinc-800">
                        <svg class="w-16 h-16 text-zinc-300 mx-auto mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                        <h3 class="text-xl font-bold text-zinc-900 dark:text-white">No Courses Found</h3>
                        <p class="text-zinc-500">We're currently preparing new exciting content for you.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-16 text-center">
                <a href="#"
                    class="inline-flex items-center justify-center px-10 py-4 font-bold text-zinc-900 dark:text-white border-2 border-zinc-900 dark:border-white hover:bg-zinc-900 hover:text-white dark:hover:bg-white dark:hover:text-zinc-950 rounded-xl transition duration-200">
                    View All Courses
                </a>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section class="py-24 bg-zinc-950 text-white overflow-hidden relative">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-indigo-600 skew-x-12 translate-x-1/2 opacity-20"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-wrap -mx-4 items-center">
                <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
                    <span
                        class="inline-block py-1 px-3 mb-4 text-xs font-semibold text-indigo-400 bg-indigo-400/10 rounded-full uppercase tracking-wider">Our
                        Benefits</span>
                    <h2 class="text-4xl md:text-5xl font-extrabold mb-8 leading-tight">Why Choose <span
                            class="text-indigo-400">EduLearn Pro</span>?</h2>
                    <div class="space-y-8">
                        <div class="flex gap-6">
                            <div
                                class="w-14 h-14 bg-indigo-500 rounded-2xl flex-shrink-0 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">Expert Instructors</h3>
                                <p class="text-zinc-400">Learn from industry leading professionals who bring years of
                                    real-world experience to your screen.</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div
                                class="w-14 h-14 bg-indigo-500 rounded-2xl flex-shrink-0 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">Verified Certificates</h3>
                                <p class="text-zinc-400">Get recognized by top employers worldwide with our globally
                                    accepted course completion certificates.</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div
                                class="w-14 h-14 bg-indigo-500 rounded-2xl flex-shrink-0 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">Learn Anywhere</h3>
                                <p class="text-zinc-400">Smooth learning experience on all your devices. Switch between
                                    your mobile, tablet, or desktop instantly.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 px-4 relative">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4 pt-12">
                            <div class="aspect-[4/5] bg-zinc-800 rounded-3xl overflow-hidden relative group">
                                <div
                                    class="absolute inset-0 bg-indigo-600/20 group-hover:bg-indigo-600/0 transition duration-300">
                                </div>
                            </div>
                            <div class="aspect-square bg-zinc-800 rounded-3xl overflow-hidden relative group">
                                <div
                                    class="absolute inset-0 bg-indigo-600/20 group-hover:bg-indigo-600/0 transition duration-300">
                                </div>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="aspect-square bg-zinc-800 rounded-3xl overflow-hidden relative group">
                                <div
                                    class="absolute inset-0 bg-indigo-600/20 group-hover:bg-indigo-600/0 transition duration-300">
                                </div>
                            </div>
                            <div class="aspect-[4/5] bg-zinc-800 rounded-3xl overflow-hidden relative group">
                                <div
                                    class="absolute inset-0 bg-indigo-600/20 group-hover:bg-indigo-600/0 transition duration-300">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Join Section -->
    <section class="py-24">
        <div class="container mx-auto px-6">
            <div class="bg-indigo-600 rounded-[3rem] p-12 md:p-20 text-center relative overflow-hidden">
                <div
                    class="absolute top-0 left-0 w-64 h-64 bg-white/10 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl">
                </div>
                <div
                    class="absolute bottom-0 right-0 w-64 h-64 bg-black/10 rounded-full translate-x-1/2 translate-y-1/2 blur-3xl">
                </div>

                <div class="relative z-10 max-w-3xl mx-auto">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-8">Ready to Start Your Learning
                        Journey?</h2>
                    <p class="text-indigo-100 text-lg mb-12">Join millions of students and start mastering new skills
                        today. No credit card required to explore our free courses.</p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="{{ route('register') }}"
                            class="px-10 py-5 bg-white text-indigo-600 font-black rounded-2xl hover:bg-zinc-100 transition shadow-xl">Get
                            Started Now</a>
                        <a href="#"
                            class="px-10 py-5 bg-indigo-700 text-white font-black rounded-2xl hover:bg-indigo-800 transition">Contact
                            Sales</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
