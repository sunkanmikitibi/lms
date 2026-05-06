<div class="max-w-4xl mx-auto py-8">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ __('Edit Course') }}</h1>
            <p class="text-slate-500 mt-1">{{ __('Refine your content and keep your students up to date.') }}</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('instructor.courses.curriculum', $course) }}"
                class="inline-flex items-center px-6 py-3 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-sm font-bold rounded-xl hover:bg-indigo-600 hover:text-white transition-all active:scale-95"
                wire:navigate>
                <span class="material-icons text-sm mr-2">view_stream</span>
                {{ __('Update Curriculum') }}
            </a>
            <a href="{{ route('instructor.courses') }}"
                class="text-sm font-bold text-slate-600 hover:text-indigo-600 flex items-center gap-2 transition-colors"
                wire:navigate>
                <span class="material-icons text-sm">arrow_back</span>
                {{ __('Back') }}
            </a>
        </div>
    </div>

    @if (session()->has('message'))
        <div
            class="mb-8 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800/30 p-4 rounded-2xl flex items-center gap-3">
            <span class="material-icons text-emerald-500">check_circle</span>
            <p class="text-sm text-emerald-800 dark:text-emerald-400 font-bold">{{ session('message') }}</p>
        </div>
    @endif

    <form wire:submit="save" class="space-y-8">
        <div
            class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm overflow-hidden">
            <div
                class="p-8 border-b border-slate-100 dark:border-zinc-800 bg-slate-50/50 dark:bg-zinc-800/30 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Course Settings') }}</h3>
                    <p class="text-xs text-slate-500 mt-1 uppercase tracking-widest font-bold">
                        {{ __('Manage visibility and core info') }}</p>
                </div>

                <div class="max-w-[200px]">
                    <flux:field>
                        <flux:label>{{ __('Status') }}</flux:label>
                        <flux:select wire:model.live="status" class="rounded-xl">
                            <option value="draft">{{ __('Draft') }}</option>
                            <option value="published">{{ __('Published') }}</option>
                            <option value="archived">{{ __('Archived') }}</option>
                        </flux:select>
                        <flux:error name="status" />
                    </flux:field>
                </div>
            </div>

            <div class="p-8 space-y-6">
                <!-- Title & Slug -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <flux:input wire:model.live="title" :label="__('Course Title')" required class="rounded-xl" />
                    </div>
                    <div>
                        <flux:input wire:model="slug" :label="__('URL Slug')" class="rounded-xl" />
                    </div>
                </div>

                <!-- Thumbnail -->
                <div>
                    <flux:field>
                        <flux:label>{{ __('Course Thumbnail') }}</flux:label>

                        <div class="mt-2 flex items-center gap-6">
                            @if ($thumbnail && method_exists($thumbnail, 'isPreviewable') && $thumbnail->isPreviewable())
                                <img src="{{ $thumbnail->temporaryUrl() }}"
                                    class="h-32 w-48 object-cover rounded-xl border border-zinc-200 dark:border-zinc-700">
                            @elseif ($oldThumbnail)
                                <img src="{{ asset('storage/' . $oldThumbnail) }}"
                                    class="h-32 w-48 object-cover rounded-xl border border-zinc-200 dark:border-zinc-700">
                            @else
                                <div
                                    class="h-32 w-48 bg-zinc-100 dark:bg-zinc-800 rounded-xl flex items-center justify-center text-zinc-400 border border-zinc-200 dark:border-zinc-700">
                                    <span class="material-icons text-4xl">image</span>
                                </div>
                            @endif

                            <div class="flex-1">
                                <input type="file" wire:model="thumbnail"
                                    class="block w-full text-sm text-slate-500
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-full file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-indigo-50 file:text-indigo-700
                                  hover:file:bg-indigo-100
                                " />
                                <p class="mt-2 text-xs text-zinc-500">PNG, JPG, GIF up to 1MB. Recommended size:
                                    1280x720px.</p>
                                <flux:error name="thumbnail" />
                            </div>
                        </div>
                    </flux:field>
                </div>

                <!-- Category & Level -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:field>
                        <flux:label>{{ __('Category') }}</flux:label>
                        <flux:select wire:model="category_id" class="rounded-xl">
                            <option value="">{{ __('Select a category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </flux:select>
                        <flux:error name="category_id" />
                    </flux:field>

                    <flux:field>
                        <flux:label>{{ __('Experience Level') }}</flux:label>
                        <flux:select wire:model="level" class="rounded-xl">
                            <option value="beginner">{{ __('Beginner') }}</option>
                            <option value="intermediate">{{ __('Intermediate') }}</option>
                            <option value="advanced">{{ __('Advanced') }}</option>
                        </flux:select>
                        <flux:error name="level" />
                    </flux:field>
                </div>

                <!-- Description -->
                <flux:textarea wire:model="description" :label="__('Course Description')" rows="6"
                    class="rounded-2xl" />

                <!-- Pricing -->
                <div class="max-w-xs">
                    <flux:input wire:model="price" type="number" step="0.01" min="0" :label="__('Price (N)')"
                        icon="banknotes" class="rounded-xl" />
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4">
            <flux:button :href="route('instructor.courses')" variant="ghost" class="rounded-xl font-bold px-8 py-3"
                wire:navigate>
                {{ __('Discard Changes') }}
            </flux:button>
            <flux:button type="submit" variant="primary"
                class="!bg-indigo-600 hover:!bg-indigo-700 !text-white rounded-xl font-bold px-10 py-3 shadow-lg shadow-indigo-600/20 active:scale-95 transition-all">
                {{ __('Update Course') }}
            </flux:button>
        </div>
    </form>
</div>
