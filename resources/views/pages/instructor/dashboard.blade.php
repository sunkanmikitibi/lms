<div class="flex h-full w-full flex-1 flex-col gap-8 pb-12">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-zinc-900 dark:text-white">Instructor Dashboard</h2>
            <p class="text-sm text-zinc-500">Welcome back! Here's how your courses are performing.</p>
        </div>
        <div class="flex items-center gap-3">
            <flux:button :href="route('instructor.courses.create')" variant="primary" icon="plus"
                class="rounded-xl shadow-lg shadow-indigo-600/20">Create Course</flux:button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm relative overflow-hidden group">
            <h3 class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Total Students</h3>
            <p class="text-3xl font-black text-zinc-900 dark:text-white">{{ number_format($totalStudents) }}</p>
            <div class="mt-4 flex items-center gap-1 text-indigo-600 text-[10px] font-bold">
                <flux:icon name="users" class="size-4" />
                <span>Unique Learners</span>
            </div>
            <div
                class="absolute -right-4 -bottom-4 size-20 bg-indigo-50 dark:bg-indigo-900/10 rounded-full group-hover:scale-110 transition-transform">
            </div>
        </div>

        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm relative overflow-hidden group">
            <h3 class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Your Earnings</h3>
            <p class="text-3xl font-black text-zinc-900 dark:text-white">₦{{ number_format($totalRevenue * 0.8) }}</p>
            <div class="mt-4 flex items-center justify-between">
                <div class="flex items-center gap-1 text-emerald-600 text-[10px] font-bold">
                    <flux:icon name="banknotes" class="size-4" />
                    <span>Net (80%)</span>
                </div>
                <div class="text-[10px] text-zinc-400 font-medium">
                    Gross: ₦{{ number_format($totalRevenue) }}
                </div>
            </div>
            <div
                class="absolute -right-4 -bottom-4 size-20 bg-emerald-50 dark:bg-emerald-900/10 rounded-full group-hover:scale-110 transition-transform">
            </div>
        </div>

        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm relative overflow-hidden group">
            <h3 class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Student Progress</h3>
            <p class="text-3xl font-black text-zinc-900 dark:text-white">{{ $completionRate }}%</p>
            <div class="mt-4 flex items-center gap-1 text-amber-600 text-[10px] font-bold">
                <flux:icon name="chart-bar" class="size-4" />
                <span>Avg. Course Completion</span>
            </div>
            <div
                class="absolute -right-4 -bottom-4 size-20 bg-amber-50 dark:bg-amber-900/10 rounded-full group-hover:scale-110 transition-transform">
            </div>
        </div>

        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm relative overflow-hidden group">
            <h3 class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Active Courses</h3>
            <p class="text-3xl font-black text-zinc-900 dark:text-white">{{ $publishedCourses }}/{{ $totalCourses }}</p>
            <div class="mt-4 flex items-center gap-1 text-zinc-500 text-[10px] font-bold">
                <flux:icon name="academic-cap" class="size-4" />
                <span>Published Content</span>
            </div>
            <div
                class="absolute -right-4 -bottom-4 size-20 bg-zinc-50 dark:bg-zinc-900/50 rounded-full group-hover:scale-110 transition-transform">
            </div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Enrollment Chart -->
        <div
            class="lg:col-span-2 p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm">
            <h3 class="font-bold text-zinc-900 dark:text-white mb-6 flex items-center gap-2">
                <flux:icon name="arrow-trending-up" class="size-5 text-indigo-600" />
                Enrollment Trends (Last 7 Days)
            </h3>
            <div class="h-64">
                <canvas id="enrollmentTrendsChart"></canvas>
            </div>
        </div>

        <!-- Recent Activity -->
        <div
            class="p-6 bg-white dark:bg-zinc-800 rounded-2xl border border-neutral-200 dark:border-neutral-700 shadow-sm">
            <h3 class="font-bold text-zinc-900 dark:text-white mb-6 flex items-center gap-2">
                <flux:icon name="bell-alert" class="size-5 text-rose-500" />
                Student Activity
            </h3>
            <div class="space-y-4">
                @forelse($recentEnrollments as $enrollment)
                    <div
                        class="flex items-center justify-between py-3 border-b border-zinc-100 dark:border-zinc-700 last:border-0 last:pb-0">
                        <div class="flex items-center gap-3">
                            <div
                                class="size-8 rounded-full bg-slate-100 dark:bg-zinc-900 flex items-center justify-center text-slate-600 dark:text-slate-400 font-bold text-xs">
                                {{ $enrollment->user->initials() }}
                            </div>
                            <div>
                                <p class="text-xs font-bold text-zinc-900 dark:text-white">{{ $enrollment->user->name }}
                                </p>
                                <p class="text-[10px] text-zinc-500 italic truncate max-w-[120px]">
                                    {{ $enrollment->course->title }}
                                </p>
                            </div>
                        </div>
                        <span
                            class="text-[9px] text-zinc-400 font-medium">{{ $enrollment->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <div class="py-12 text-center text-zinc-500">
                        <p class="text-sm">No recent activity.</p>
                    </div>
                @endforelse
            </div>
            <a href="{{ route('instructor.courses') }}"
                class="mt-6 block text-center text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline">View
                All Courses</a>
        </div>
    </div>

    <!-- Chart Script -->
    @once
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('livewire:navigated', () => {
                const ctx = document.getElementById('enrollmentTrendsChart')?.getContext('2d');
                if (ctx) {
                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: {!! json_encode($enrollmentTrends->pluck('date')) !!},
                            datasets: [{
                                label: 'New Students',
                                data: {!! json_encode($enrollmentTrends->pluck('total')) !!},
                                backgroundColor: '#4f46e5',
                                borderRadius: 8,
                                barThickness: 20
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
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
            });
        </script>
    @endonce
</div>
