<div class="p-8 pb-24">
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">My Certificates</h1>
        <p class="text-slate-500 mt-1">Your earned achievements and credentials.</p>
    </div>

    @if ($certificates->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($certificates as $certificate)
                <div
                    class="group bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 overflow-hidden hover:shadow-xl hover:shadow-indigo-600/5 transition-all duration-300">
                    <!-- Certificate Visual -->
                    <div
                        class="relative h-40 bg-gradient-to-br from-indigo-600 via-indigo-700 to-purple-700 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 opacity-10">
                            <svg class="w-full h-full" viewBox="0 0 200 200" fill="none">
                                <pattern id="cert-{{ $certificate->id }}" x="0" y="0" width="20" height="20"
                                    patternUnits="userSpaceOnUse">
                                    <circle cx="1" cy="1" r="1" fill="white" />
                                </pattern>
                                <rect width="200" height="200" fill="url(#cert-{{ $certificate->id }})" />
                            </svg>
                        </div>
                        <div class="relative text-center text-white">
                            <flux:icon name="trophy" class="size-10 mx-auto mb-2 opacity-80" />
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-indigo-200">Certificate of
                                Completion</p>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="p-5">
                        <h3 class="font-bold text-slate-900 dark:text-white text-lg leading-tight mb-2 line-clamp-2">
                            {{ $certificate->course->title }}
                        </h3>
                        <div class="flex items-center gap-2 text-xs text-slate-500 mb-4">
                            <span>by {{ $certificate->course->instructor->name ?? 'Instructor' }}</span>
                            <span>•</span>
                            <span>{{ $certificate->issued_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-[10px] text-slate-400 mb-4">
                            <flux:icon name="finger-print" class="size-3" />
                            <span class="font-mono">{{ $certificate->certificate_number }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('certificates.download', $certificate) }}"
                                class="flex-1 text-center px-4 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition shadow-sm">
                                Download PDF
                            </a>
                            <a href="{{ route('certificates.show', $certificate->certificate_number) }}"
                                class="px-4 py-2.5 border border-slate-200 dark:border-zinc-700 text-sm font-bold text-slate-700 dark:text-zinc-300 rounded-xl hover:bg-slate-50 dark:hover:bg-zinc-800 transition">
                                Verify
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-20">
            <div
                class="w-20 h-20 bg-slate-100 dark:bg-zinc-800 rounded-full flex items-center justify-center mx-auto mb-6">
                <flux:icon name="trophy" class="size-10 text-slate-300 dark:text-zinc-600" />
            </div>
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">No Certificates Yet</h3>
            <p class="text-slate-500 max-w-md mx-auto mb-6">Complete a course to earn your first certificate. Keep
                learning and collect your achievements!</p>
            <a href="{{ route('student.courses') }}"
                class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20">
                Browse Courses
            </a>
        </div>
    @endif
</div>
