<div class="max-w-4xl mx-auto py-8">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ __('Create New Course') }}</h1>
            <p class="text-slate-500 mt-1">{{ __('Set the foundation for your new learning masterpiece.') }}</p>
        </div>
        <a href="{{ route('instructor.courses') }}"
            class="text-sm font-bold text-slate-600 hover:text-indigo-600 flex items-center gap-2 transition-colors"
            wire:navigate>
            <span class="material-icons text-sm">arrow_back</span>
            {{ __('Back to Dashboard') }}
        </a>
    </div>

    <form wire:submit="save" class="space-y-8">
        <div
            class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm overflow-hidden">
            <div class="p-8 border-b border-slate-100 dark:border-zinc-800 bg-slate-50/50 dark:bg-zinc-800/30">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Course Information') }}</h3>
                <p class="text-xs text-slate-500 mt-1 uppercase tracking-widest font-bold">
                    {{ __('Basic details about your course') }}</p>
            </div>

            <div class="p-8 space-y-6">
                <!-- Title & Slug -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <flux:input wire:model.live="title" :label="__('Course Title')"
                            placeholder="e.g. Master Modern Web Design" required autofocus class="rounded-xl" />
                    </div>
                    <div>
                        <flux:input wire:model="slug" :label="__('URL Slug')" readonly
                            class="bg-slate-50 dark:bg-zinc-800/50 cursor-not-allowed rounded-xl opacity-75" />
                    </div>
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
                    placeholder="Describe what students will learn in this course..." class="rounded-2xl" />

                <!-- Pricing -->
                <div class="max-w-xs">
                    <flux:input wire:model="price" type="number" step="0.01" min="0" :label="__('Price (N)')"
                        placeholder="0.00" icon="banknotes" class="rounded-xl" />
                    <p class="text-[10px] text-slate-400 mt-2 italic">{{ __('Set to 0 for a free course.') }}</p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4">
            <flux:button :href="route('instructor.courses')" variant="ghost" class="rounded-xl font-bold px-8 py-3"
                wire:navigate>
                {{ __('Cancel') }}
            </flux:button>
            <flux:button type="submit" variant="primary"
                class="!bg-indigo-600 hover:!bg-indigo-700 !text-white rounded-xl font-bold px-10 py-3 shadow-lg shadow-indigo-600/20 active:scale-95 transition-all">
                {{ __('Create & Continue') }}
            </flux:button>
        </div>
    </form>
</div>
