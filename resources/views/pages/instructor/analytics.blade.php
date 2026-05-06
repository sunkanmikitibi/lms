<div class="p-8 pb-24">
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">Instructor Analytics</h1>
        <p class="text-slate-500 mt-1">Track your course performance, revenue, and student growth.</p>
    </div>

    <!-- Hero Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg text-emerald-600">
                    <flux:icon name="banknotes" class="size-5" />
                </div>
            </div>
            <p class="text-sm font-medium text-slate-500">Total Revenue</p>
            <h3 class="text-2xl font-black text-slate-900 dark:text-white">₦{{ number_format($stats['total_revenue']) }}
            </h3>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-6 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg text-indigo-600">
                    <flux:icon name="users" class="size-5" />
                </div>
            </div>
            <p class="text-sm font-medium text-slate-500">Total Students</p>
            <h3 class="text-2xl font-black text-slate-900 dark:text-white">{{ number_format($stats['total_students']) }}
            </h3>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-6 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-purple-50 dark:bg-purple-900/20 rounded-lg text-purple-600">
                    <flux:icon name="academic-cap" class="size-5" />
                </div>
            </div>
            <p class="text-sm font-medium text-slate-500">Course Enrollments</p>
            <h3 class="text-2xl font-black text-slate-900 dark:text-white">
                {{ number_format($stats['total_enrollments']) }}</h3>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-6 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2 bg-amber-50 dark:bg-amber-900/20 rounded-lg text-amber-600">
                    <flux:icon name="star" class="size-5" />
                </div>
            </div>
            <p class="text-sm font-medium text-slate-500">Avg. Course Rating</p>
            <h3 class="text-2xl font-black text-slate-900 dark:text-white">{{ $stats['avg_rating'] }} / 5.0</h3>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        <div class="bg-white dark:bg-zinc-900 p-8 rounded-3xl border border-slate-100 dark:border-zinc-800 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6">Revenue Growth (Last 6 Months)</h3>
            <canvas id="revenueChart" height="300"></canvas>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-8 rounded-3xl border border-slate-100 dark:border-zinc-800 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6">Enrollment Trends</h3>
            <canvas id="enrollmentChart" height="300"></canvas>
        </div>
    </div>

    <!-- Top Courses -->
    <div
        class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-100 dark:border-zinc-800 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-slate-100 dark:border-zinc-800">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Top Performing Courses</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 dark:bg-zinc-950">
                        <th class="px-8 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Course</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                            Students</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-right">
                            Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                    @foreach ($topCourses as $course)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-zinc-800/50 transition">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 bg-slate-100 dark:bg-zinc-800 rounded-xl overflow-hidden flex-shrink-0">
                                        @if ($course->thumbnail)
                                            <img src="{{ asset($course->thumbnail) }}"
                                                class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                <flux:icon name="book-open" class="size-6" />
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900 dark:text-white">{{ $course->title }}</p>
                                        <p class="text-xs text-slate-500">{{ $course->category->name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-center font-medium text-slate-900 dark:text-white">
                                {{ number_format($course->enrollments_count) }}
                            </td>
                            <td class="px-8 py-5 text-right font-bold text-indigo-600">
                                ₦{{ number_format($course->price * $course->enrollments_count) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('livewire:navigated', () => {
                const ctxRevenue = document.getElementById('revenueChart');
                const ctxEnrollment = document.getElementById('enrollmentChart');

                if (ctxRevenue) {
                    new Chart(ctxRevenue, {
                        type: 'line',
                        data: {
                            labels: @json($revenueTrends->pluck('month')),
                            datasets: [{
                                label: 'Revenue (₦)',
                                data: @json($revenueTrends->pluck('total')),
                                borderColor: '#4f46e5',
                                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                }

                if (ctxEnrollment) {
                    new Chart(ctxEnrollment, {
                        type: 'bar',
                        data: {
                            labels: @json($enrollmentTrends->pluck('month')),
                            datasets: [{
                                label: 'Students',
                                data: @json($enrollmentTrends->pluck('total')),
                                backgroundColor: '#a855f7',
                                borderWidth: 0,
                                borderRadius: 8
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
</div>
