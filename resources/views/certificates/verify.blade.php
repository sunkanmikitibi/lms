<x-layouts.app :title="'Verify Certificate - ' . $certificate->certificate_number">
    <div class="min-h-screen bg-zinc-50 dark:bg-zinc-900 flex flex-col items-center justify-center p-6">
        <div
            class="bg-white dark:bg-zinc-800 p-8 md:p-12 rounded-2xl shadow-xl max-w-2xl w-full text-center border border-zinc-100 dark:border-zinc-800">
            <!-- Icon -->
            <div
                class="w-24 h-24 mx-auto bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center mb-8">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-zinc-900 dark:text-white mb-4">Valid Certificate</h1>
            <p class="text-zinc-500 dark:text-zinc-400 text-lg mb-8">This certificate is valid using the verification
                code below.</p>

            <div
                class="bg-zinc-50 dark:bg-zinc-900/50 rounded-2xl p-8 border border-zinc-200 dark:border-zinc-700 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-left">
                    <div>
                        <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider mb-1">Recipient</p>
                        <p class="text-xl font-bold text-zinc-900 dark:text-white">{{ $certificate->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider mb-1">Course</p>
                        <p class="text-xl font-bold text-zinc-900 dark:text-white">{{ $certificate->course->title }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider mb-1">Issued On</p>
                        <p class="text-lg font-medium text-zinc-900 dark:text-white">
                            {{ $certificate->issued_at->format('F d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider mb-1">Certificate ID</p>
                        <p class="text-lg font-medium font-mono text-zinc-900 dark:text-white select-all">
                            {{ $certificate->certificate_number }}</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('courses.show', $certificate->course) }}"
                class="inline-flex items-center justify-center px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all shadow-md shadow-indigo-600/20">
                View Course
            </a>
        </div>

        <p class="mt-8 text-zinc-500 text-sm">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </p>
    </div>
</x-layouts.app>
