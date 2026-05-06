<div class="flex h-auto min-h-screen w-full flex-col overflow-x-hidden">
    <!-- Hero Section -->
    <section class="w-full max-w-7xl mx-auto px-6 py-16 md:py-24 text-center">
        <div
            class="inline-block px-4 py-1.5 mb-6 text-sm font-semibold tracking-wide text-indigo-600 uppercase bg-indigo-50 dark:bg-indigo-900/30 rounded-full">
            Platform Capabilities
        </div>
        <h1 class="text-slate-900 dark:text-white text-4xl md:text-6xl font-black leading-tight tracking-tight mb-6">
            Everything you need to <span class="text-indigo-600">master any skill.</span>
        </h1>
        <p class="text-slate-600 dark:text-slate-400 text-lg md:text-xl max-w-3xl mx-auto mb-10">
            EduLearn Pro combines interactive tools, deep analytics, and a vibrant community to create the ultimate
            learning environment.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}"
                class="h-14 flex items-center justify-center px-8 bg-indigo-600 text-white rounded-xl font-bold text-lg shadow-lg shadow-indigo-600/20 hover:scale-105 transition-transform">
                Start Learning Now
            </a>
            <button
                class="h-14 px-8 bg-white dark:bg-slate-800 text-slate-900 dark:text-white border border-slate-200 dark:border-slate-700 rounded-xl font-bold text-lg hover:bg-slate-50 transition-colors">
                Watch Demo
            </button>
        </div>
    </section>

    <!-- Bento Grid Features -->
    <section class="w-full max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <!-- Large Feature: Analytics -->
            <div
                class="md:col-span-8 group relative overflow-hidden rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-8 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex flex-col h-full justify-between">
                    <div>
                        <span class="material-symbols-outlined text-4xl text-indigo-600 mb-4">insights</span>
                        <h3 class="text-2xl font-bold mb-3">Advanced Learning Analytics</h3>
                        <p class="text-slate-600 dark:text-slate-400 max-w-md">Track every minute of your progress with
                            detailed heatmaps, performance trends, and AI-driven recommendations based on your weak
                            points.</p>
                    </div>
                    <div class="mt-8 rounded-xl overflow-hidden border border-slate-100 dark:border-slate-700">
                        <img class="w-full object-cover aspect-video group-hover:scale-105 transition-transform duration-500"
                            alt="Analytics Dashboard"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDpDNYRLdg2eoHZ0gQXKErrcF1NyWYsOCW0mC32kJuF8UQ7CyX9oemQ33bIiL6uvOUOKtdcvI-LxKJqvvglh8Ldl5PnA-xwNccQnB99aYS-9Xf4WR8u_Oc_6b23KGGEBap9qXxvEV-C_Z5KSbR6lhtUaABQkRBaMQKEN6Rk0RJyiFgoCLvhHxC1VEOh4XMszRW2CP5QaWKbKcmlP2nZ9NqmzJ4kma10JlhewgOp0G88c-4hOzY45Gz3UKb-cvP7DWvIYvq0b5_temw" />
                    </div>
                </div>
            </div>
            <!-- Side Feature: Mobile -->
            <div
                class="md:col-span-4 bg-indigo-600 rounded-3xl p-8 text-white flex flex-col justify-between shadow-lg shadow-indigo-600/20">
                <div>
                    <span class="material-symbols-outlined text-4xl mb-4">smartphone</span>
                    <h3 class="text-2xl font-bold mb-3">Mobile-First Design</h3>
                    <p class="text-indigo-100 opacity-90">Learn on the go. Our mobile app supports offline downloads and
                        seamless state syncing across all your devices.</p>
                </div>
                <div class="mt-8 flex justify-center">
                    <span class="material-symbols-outlined text-[120px] opacity-20">cloud_download</span>
                </div>
            </div>
            <!-- Bottom Grid -->
            <div
                class="md:col-span-4 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-8 shadow-sm">
                <span class="material-symbols-outlined text-4xl text-indigo-600 mb-4">quiz</span>
                <h3 class="text-xl font-bold mb-2">Interactive Quizzes</h3>
                <p class="text-slate-600 dark:text-slate-400">Master subjects through gamified assessments with instant
                    feedback loops.</p>
            </div>
            <div
                class="md:col-span-4 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-8 shadow-sm">
                <span class="material-symbols-outlined text-4xl text-indigo-600 mb-4">groups</span>
                <h3 class="text-xl font-bold mb-2">Global Community</h3>
                <p class="text-slate-600 dark:text-slate-400">Join thousands of students in dedicated study groups and
                    peer-to-peer forums.</p>
            </div>
            <div
                class="md:col-span-4 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-8 shadow-sm">
                <span class="material-symbols-outlined text-4xl text-indigo-600 mb-4">workspace_premium</span>
                <h3 class="text-xl font-bold mb-2">Verified Credentials</h3>
                <p class="text-slate-600 dark:text-slate-400">Earn industry-recognized certificates to showcase your
                    achievements on LinkedIn.</p>
            </div>
        </div>
    </section>

    <!-- Alternating Detailed Feature Rows -->
    <section class="w-full bg-white dark:bg-zinc-900/50 py-20 mt-12">
        <div class="max-w-7xl mx-auto px-6 flex flex-col gap-24">
            <!-- Row 1: Quizzes -->
            <div class="flex flex-col md:flex-row items-center gap-12 md:gap-20">
                <div class="flex-1 space-y-6">
                    <div
                        class="w-12 h-12 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center">
                        <span class="material-symbols-outlined text-indigo-600">edit_note</span>
                    </div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Immersive Assessment Experience</h2>
                    <p class="text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
                        Our quiz engine isn't just about multiple-choice questions. We offer coding sandboxes,
                        drag-and-drop diagrams, and open-ended peer-reviewed assignments.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-slate-700 dark:text-slate-300">
                            <span class="material-symbols-outlined text-green-500 text-sm">check_circle</span>
                            Live coding challenges with instant validation
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 dark:text-slate-300">
                            <span class="material-symbols-outlined text-green-500 text-sm">check_circle</span>
                            Personalized question banks based on difficulty
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 dark:text-slate-300">
                            <span class="material-symbols-outlined text-green-500 text-sm">check_circle</span>
                            Timed mock exams for professional certification prep
                        </li>
                    </ul>
                </div>
                <div class="flex-1">
                    <div class="relative bg-gradient-to-br from-indigo-500/5 to-indigo-500/20 rounded-3xl p-4">
                        <img class="rounded-2xl shadow-2xl border border-white/20" alt="Assessment Experience"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuA1U0xqN2YBTKfhUuaSE2G2QCR89xxdxflxsUU3Uz-sGHTlhOhvw5YTaxaF27aUoXbhwVK8fpY3rE3PeiIKGjMQayrP0yYX_74einsLxMLTXIjkJVvC2BQPREx97MnE3WmqRvZhJxleppfMroGPW7xsTDVXms-ZyoIJXSnkwonLb6N-F5aXH8gpN1uYlCFVYrKA3gQylksn5zURyAmDhvItFVdmaiqzJPiNqq-KmS69i40KI8SGDwfLcAP9x8AZK13GYkgCIOd_v8w" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="w-full max-w-7xl mx-auto px-6 py-20">
        <div
            class="bg-indigo-600 rounded-[2.5rem] p-8 md:p-16 text-center text-white relative overflow-hidden shadow-2xl shadow-indigo-600/20">
            <div class="relative z-10 max-w-2xl mx-auto">
                <h2 class="text-3xl md:text-5xl font-black mb-6">Ready to transform your skills?</h2>
                <p class="text-lg md:text-xl text-indigo-100 mb-10 opacity-90">
                    Join over 2 million learners today. Get unlimited access to all features for just one monthly price.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}"
                        class="h-14 flex items-center justify-center px-10 bg-white text-indigo-600 rounded-xl font-bold text-lg shadow-xl hover:scale-105 transition-transform">
                        Start Free Trial
                    </a>
                    <a href="#"
                        class="h-14 flex items-center justify-center px-10 bg-transparent border border-white/30 rounded-xl font-bold text-lg hover:bg-white/10 transition-colors">
                        Contact Sales
                    </a>
                </div>
            </div>
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-20 -mt-20 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-black/10 rounded-full -ml-20 -mb-20 blur-3xl"></div>
        </div>
    </section>
</div>
