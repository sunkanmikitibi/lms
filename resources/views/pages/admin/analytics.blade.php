<div class="flex h-full w-full flex-1 flex-col gap-8 pb-12">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-zinc-900 dark:text-white">Platform Analytics</h2>
            <p class="text-sm text-zinc-500">Comprehensive overview of platform performance and growth.</p>
        </div>
        <div class="flex items-center gap-2">
            <span
                class="px-3 py-1 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-[10px] font-black uppercase tracking-widest rounded-full">Live
                Data</span>
        </div>
    </div>

    <!-- Hero Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm">
            <h3 class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Total Revenue</h3>
            <p class="text-3xl font-black text-zinc-900 dark:text-white">₦{{ number_format($stats['total_revenue']) }}
            </p>
            <div class="mt-4 flex items-center gap-1 text-emerald-600 text-[10px] font-bold">
                <flux:icon name="banknotes" class="size-4" />
                <span>Lifetime Earnings</span>
            </div>
        </div>

        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm">
            <h3 class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Total Students</h3>
            <p class="text-3xl font-black text-zinc-900 dark:text-white">{{ number_format($stats['total_students']) }}
            </p>
            <div class="mt-4 flex items-center gap-1 text-indigo-600 text-[10px] font-bold">
                <flux:icon name="users" class="size-4" />
                <span>Active Learners</span>
            </div>
        </div>

        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm">
            <h3 class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Enrollments</h3>
            <p class="text-3xl font-black text-zinc-900 dark:text-white">
                {{ number_format($stats['total_enrollments']) }}</p>
            <div class="mt-4 flex items-center gap-1 text-amber-600 text-[10px] font-bold">
                <flux:icon name="academic-cap" class="size-4" />
                <span>Course Entries</span>
            </div>
        </div>

        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm">
            <h3 class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Avg. Satisfaction</h3>
            <p class="text-3xl font-black text-zinc-900 dark:text-white">{{ $stats['avg_rating'] }}/5</p>
            <div class="mt-4 flex items-center gap-1 text-rose-500 text-[10px] font-bold">
                <flux:icon name="star" variant="solid" class="size-4" />
                <span>User Reviews</span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue & Enrollment Trends -->
        <div class="lg:col-span-2 space-y-6">
            <div
                class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm">
                <h3 class="font-bold text-zinc-900 dark:text-white mb-6">Growth Trends</h3>
                <div class="h-80">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>

            <!-- Top Courses -->
            <div
                class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm">
                <h3 class="font-bold text-zinc-900 dark:text-white mb-6">Top Performing Courses</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="text-zinc-400 border-b border-zinc-100 dark:border-zinc-700">
                                <th class="pb-3 font-medium">Course Title</th>
                                <th class="pb-3 font-medium">Instructor</th>
                                <th class="pb-3 font-medium">Students</th>
                                <th class="pb-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700">
                            @foreach ($topCourses as $course)
                                <tr>
                                    <td class="py-4 font-bold text-zinc-900 dark:text-white">{{ $course->title }}</td>
                                    <td class="py-4 text-zinc-500">{{ $course->instructor->name }}</td>
                                    <td class="py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="font-black">{{ $course->enrollments_count }}</span>
                                            <div
                                                class="w-16 bg-zinc-100 dark:bg-zinc-900 h-1.5 rounded-full overflow-hidden">
                                                <div class="bg-indigo-600 h-full"
                                                    style="width: {{ min(100, ($course->enrollments_count / max(1, $stats['total_enrollments'])) * 500) }}%">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <span
                                            class="text-[10px] font-black uppercase tracking-tighter px-2 py-0.5 rounded bg-emerald-50 text-emerald-600 dark:bg-emerald-900/20 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800">Popular</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar Charts -->
        <div class="space-y-6">
            <div
                class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm">
                <h3 class="font-bold text-zinc-900 dark:text-white mb-6">Category Distribution</h3>
                <div class="h-64">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>

            <div
                class="p-6 bg-indigo-600 rounded-2xl shadow-xl shadow-indigo-600/20 text-white relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="font-bold mb-2">Payout Estimates</h3>
                    <p class="text-xs text-indigo-100 mb-6">Calculated based on 20% platform fee.</p>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center text-sm">
                            <span>Instructor Share</span>
                            <span class="font-black text-lg">₦{{ number_format($stats['total_revenue'] * 0.8) }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span>Platform Fee</span>
                            <span class="font-black text-lg">₦{{ number_format($stats['total_revenue'] * 0.2) }}</span>
                        </div>
                    </div>
                </div>
                <div class="absolute -right-8 -bottom-8 size-32 bg-indigo-500 rounded-full opacity-20"></div>
            </div>
        </div>
    </div>

    <!-- Scripts for Chart.js -->
    @once
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('livewire:navigated', () => {
                const ctxGrowth = document.getElementById('growthChart')?.getContext('2d');
                if (ctxGrowth) {
                    new Chart(ctxGrowth, {
                        type: 'line',
                        data: {
                            labels: {!! json_encode($revenueTrends->pluck('month')) !!},
                            datasets: [{
                                    label: 'Revenue (₦)',
                                    data: {!! json_encode($revenueTrends->pluck('total')) !!},
                                    borderColor: '#4f46e5',
                                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                                    fill: true,
                                    tension: 0.4,
                                    borderWidth: 3,
                                    pointRadius: 4,
                                    pointBackgroundColor: '#4f46e5'
                                },
                                {
                                    label: 'Enrollments',
                                    data: {!! json_encode($enrollmentTrends->pluck('total')) !!},
                                    borderColor: '#10b981',
                                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                    fill: true,
                                    tension: 0.4,
                                    borderWidth: 3,
                                    pointRadius: 4,
                                    pointBackgroundColor: '#10b981',
                                    yAxisID: 'y1'
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                mode: 'index',
                                intersect: false,
                            },
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'bottom'
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: 'rgba(0,0,0,0.05)'
                                    },
                                    ticks: {
                                        font: {
                                            size: 10
                                        }
                                    }
                                },
                                y1: {
                                    beginAtZero: true,
                                    position: 'right',
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        font: {
                                            size: 10
                                        }
                                    }
                                },
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        font: {
                                            size: 10
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                const ctxCategory = document.getElementById('categoryChart')?.getContext('2d');
                if (ctxCategory) {
                    new Chart(ctxCategory, {
                        type: 'doughnut',
                        data: {
                            labels: {!! json_encode($categoryDistribution->pluck('name')) !!},
                            datasets: [{
                                data: {!! json_encode($categoryDistribution->pluck('count')) !!},
                                backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6',
                                    '#6366f1'
                                ],
                                hoverOffset: 4,
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        boxWidth: 10,
                                        font: {
                                            size: 10
                                        }
                                    }
                                }
                            },
                            cutout: '70%'
                        }
                    });
                }
            });
        </script>
    @endonce
</div>
