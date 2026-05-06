<div class="p-8 pb-24">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Platform Settings</h1>
        <p class="text-slate-500 mt-1">Configure site branding, financial parameters, and global settings.</p>
    </div>

    <div class="max-w-4xl">
        @if (session()->has('success'))
            <div
                class="mb-6 px-6 py-4 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 font-bold rounded-2xl flex items-center shadow-sm">
                <span class="material-icons mr-2">check_circle</span>
                {{ session('success') }}
            </div>
        @endif

        <form wire:submit="save" class="space-y-6">
            <!-- General Settings -->
            <div
                class="bg-white dark:bg-zinc-900 p-8 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm">
                <h3
                    class="text-lg font-black text-slate-900 dark:text-white mb-6 uppercase tracking-widest text-[10px]">
                    General Branding</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700 dark:text-zinc-300">Site Name</label>
                        <input wire:model="site_name" type="text"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-zinc-950 border-transparent rounded-xl focus:ring-2 focus:ring-indigo-600 focus:bg-white dark:focus:bg-zinc-900 transition-all">
                        @error('site_name')
                            <span class="text-xs text-rose-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700 dark:text-zinc-300">Site Tagline</label>
                        <input wire:model="site_tagline" type="text"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-zinc-950 border-transparent rounded-xl focus:ring-2 focus:ring-indigo-600 focus:bg-white dark:focus:bg-zinc-900 transition-all">
                        @error('site_tagline')
                            <span class="text-xs text-rose-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Financial Settings -->
            <div
                class="bg-white dark:bg-zinc-900 p-8 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm">
                <h3
                    class="text-lg font-black text-slate-900 dark:text-white mb-6 uppercase tracking-widest text-[10px]">
                    Financial Parameters</h3>

                <div class="max-w-sm">
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700 dark:text-zinc-300">Instructor Fee
                            (%)</label>
                        <div class="relative">
                            <input wire:model="instructor_fee" type="number" step="0.5"
                                class="w-full pl-4 pr-12 py-3 bg-slate-50 dark:bg-zinc-950 border-transparent rounded-xl focus:ring-2 focus:ring-indigo-600 focus:bg-white dark:focus:bg-zinc-900 transition-all">
                            <span class="absolute right-4 top-3.5 text-slate-400 font-bold">%</span>
                        </div>
                        <p class="text-[10px] text-slate-500 mt-1 italic">Platform commission taken from each course
                            sale.</p>
                        @error('instructor_fee')
                            <span class="text-xs text-rose-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end">
                <button type="submit"
                    class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 active:scale-95 transition-all">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
