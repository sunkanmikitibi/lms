<div class="max-w-5xl mx-auto py-8">
    <div class="mb-8 flex items-center justify-between">
        <div class="flex items-center gap-6">
            <a href="{{ route('instructor.courses') }}"
                class="w-12 h-12 flex items-center justify-center bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 text-slate-400 hover:text-indigo-600 hover:border-indigo-100 transition-all shadow-sm"
                wire:navigate>
                <span class="material-icons">arrow_back</span>
            </a>
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ __('Curriculum Builder') }}</h1>
                <p class="text-slate-500 mt-1 flex items-center gap-2">
                    <span class="font-bold text-indigo-600">{{ $course->title }}</span>
                    <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                    {{ __('Manage your sections and lessons') }}
                </p>
            </div>
        </div>
        <flux:button wire:click="addSection" variant="primary"
            class="!bg-indigo-600 hover:!bg-indigo-700 !text-white rounded-xl font-bold px-6 py-3 shadow-lg shadow-indigo-600/20 active:scale-95 transition-all">
            <span class="material-icons text-sm mr-2">add_circle</span>
            {{ __('New Section') }}
        </flux:button>
    </div>

    <!-- Modals -->
    <flux:modal name="section-modal" wire:model="showSectionForm" class="min-w-[400px]">
        <form wire:submit="saveSection" class="space-y-6">
            <div>
                <flux:heading size="lg">{{ $editingSectionId ? __('Edit Section') : __('Add New Section') }}
                </flux:heading>
                <flux:subheading>{{ __('Sections help organize your course content into logical steps.') }}
                </flux:subheading>
            </div>

            <flux:input wire:model="sectionTitle" :label="__('Section Title')"
                placeholder="e.g. Introduction to the Basics" required />

            <div class="flex gap-3 justify-end mt-8">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary" class="!bg-indigo-600">{{ __('Save Section') }}
                </flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal name="lesson-modal" wire:model="showLessonForm" class="min-w-[500px]">
        <form wire:submit="saveLesson" class="space-y-6">
            <div>
                <flux:heading size="lg">{{ $editingLessonId ? __('Edit Lesson') : __('Add New Lesson') }}
                </flux:heading>
                <flux:subheading>{{ __('Define the content type and details for this learning unit.') }}
                </flux:subheading>
            </div>

            <flux:input wire:model="lessonTitle" :label="__('Lesson Title')"
                placeholder="e.g. Setting up your Workspace" required />

            <div class="grid grid-cols-2 gap-4">
                <flux:field>
                    <flux:label>{{ __('Content Type') }}</flux:label>
                    <flux:select wire:model="lessonType">
                        <option value="video">{{ __('🎥 Video Lesson') }}</option>
                        <option value="text">{{ __('📝 Text Lesson') }}</option>
                        <option value="file">{{ __('📂 Resource Download') }}</option>
                        <option value="quiz">{{ __('🧠 Interactive Quiz') }}</option>
                    </flux:select>
                </flux:field>

                <flux:input wire:model="lessonDuration" type="number" :label="__('Duration (min)')" />
            </div>

            <flux:textarea wire:model="lessonContent" :label="__('Content / URL')" rows="4"
                placeholder="Enter video ID, or lesson content here..." />

            <flux:checkbox wire:model="lessonIsPreview" :label="__('Allow free preview')" />

            <div class="flex gap-3 justify-end mt-8">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary" class="!bg-indigo-600">{{ __('Save Lesson') }}
                </flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Curriculum -->
    <div class="space-y-6">
        @forelse($sections as $section)
            <div
                class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 shadow-sm overflow-hidden group/section">
                <!-- Section Header -->
                <div
                    class="px-8 py-5 bg-slate-50/50 dark:bg-zinc-800/30 flex items-center justify-between border-b border-slate-100 dark:border-zinc-800">
                    <div class="flex items-center gap-4">
                        <div class="flex flex-col opacity-0 group-hover/section:opacity-100 transition-opacity">
                            <button wire:click="moveSectionUp({{ $section->id }})"
                                class="text-slate-400 hover:text-indigo-600"><span
                                    class="material-icons text-sm">expand_less</span></button>
                            <button wire:click="moveSectionDown({{ $section->id }})"
                                class="text-slate-400 hover:text-indigo-600"><span
                                    class="material-icons text-sm">expand_more</span></button>
                        </div>
                        <div>
                            <span
                                class="text-[10px] font-black text-indigo-500 uppercase tracking-widest">{{ __('Section') }}
                                {{ $loop->iteration }}</span>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white leading-tight mt-0.5">
                                {{ $section->title }}</h3>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <flux:button wire:click="addLesson({{ $section->id }})" variant="ghost" size="sm"
                            class="font-bold !text-indigo-600 rounded-lg">
                            <span class="material-icons text-xs mr-1.5">add</span>
                            {{ __('Add Lesson') }}
                        </flux:button>
                        <flux:button wire:click="editSection({{ $section->id }})" variant="ghost" size="sm"
                            class="rounded-lg">
                            <span class="material-icons text-xs">edit</span>
                        </flux:button>
                        <flux:button wire:click="deleteSection({{ $section->id }})" variant="ghost" size="sm"
                            class="!text-red-500 rounded-lg"
                            onclick="confirm('{{ __('All lessons in this section will be deleted. Proceed?') }}') || event.stopImmediatePropagation()">
                            <span class="material-icons text-xs">delete</span>
                        </flux:button>
                    </div>
                </div>

                <!-- Lessons List -->
                <div class="divide-y divide-slate-50 dark:divide-zinc-800">
                    @forelse($section->lessons as $lesson)
                        <div
                            class="px-8 py-4 flex items-center justify-between hover:bg-slate-50/30 dark:hover:bg-zinc-800/20 transition-colors group/lesson">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-zinc-800 flex items-center justify-center text-slate-400 group-hover/lesson:bg-indigo-50 group-hover/lesson:dark:bg-indigo-900/20 group-hover/lesson:text-indigo-600 transition-all">
                                    @if ($lesson->type === 'video')
                                        <span class="material-icons text-sm">play_circle</span>
                                    @elseif($lesson->type === 'text')
                                        <span class="material-icons text-sm">article</span>
                                    @elseif($lesson->type === 'file')
                                        <span class="material-icons text-sm">file_download</span>
                                    @elseif($lesson->type === 'quiz')
                                        <span class="material-icons text-sm">quiz</span>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300">
                                        {{ $lesson->title }}</h4>
                                    <div class="flex items-center gap-3 mt-0.5">
                                        <span
                                            class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $lesson->type }}</span>
                                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                                        <span
                                            class="text-[10px] font-bold text-slate-400 uppercase">{{ $lesson->duration }}
                                            {{ __('min') }}</span>
                                        @if ($lesson->is_preview)
                                            <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                                            <span
                                                class="text-[10px] font-black text-emerald-500 uppercase tracking-widest">{{ __('Free Preview') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div
                                class="flex items-center gap-2 opacity-0 group-hover/lesson:opacity-100 transition-opacity">
                                @if ($lesson->type === 'quiz')
                                    <a href="{{ route('instructor.lessons.quiz', $lesson) }}" wire:navigate>
                                        <flux:button variant="primary" size="sm"
                                            class="!bg-indigo-600 rounded-lg">
                                            <span class="material-icons text-xs">quiz</span>
                                            <span class="ml-1">Manage Quiz</span>
                                        </flux:button>
                                    </a>
                                @endif
                                <flux:button wire:click="editLesson({{ $lesson->id }})" variant="ghost"
                                    size="sm" class="rounded-lg">
                                    <span class="material-icons text-xs">edit</span>
                                </flux:button>
                                <flux:button wire:click="deleteLesson({{ $lesson->id }})" variant="ghost"
                                    size="sm" class="!text-red-500 rounded-lg"
                                    onclick="confirm('{{ __('Delete this lesson?') }}') || event.stopImmediatePropagation()">
                                    <span class="material-icons text-xs">delete</span>
                                </flux:button>
                            </div>
                        </div>
                    @empty
                        <div class="px-8 py-10 text-center">
                            <p class="text-sm text-slate-400 italic">{{ __('No lessons in this section yet.') }}</p>
                            <flux:button wire:click="addLesson({{ $section->id }})" variant="ghost" size="sm"
                                class="mt-2 rounded-xl !text-indigo-600 font-bold">
                                {{ __('Click here to add your first lesson') }}
                            </flux:button>
                        </div>
                    @endforelse
                </div>
            </div>
        @empty
            <div
                class="py-20 text-center bg-white dark:bg-zinc-900 rounded-3xl border border-dashed border-slate-300 dark:border-zinc-800">
                <div
                    class="w-20 h-20 bg-slate-50 dark:bg-zinc-800 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300">
                    <span class="material-icons text-4xl">inventory_2</span>
                </div>
                <h3 class="text-xl font-extrabold text-slate-900 dark:text-white">{{ __('Build your curriculum') }}
                </h3>
                <p class="text-slate-500 max-w-sm mx-auto mt-2 mb-8">
                    {{ __('Start by creating regular sections to group your lessons and structure your course.') }}</p>
                <flux:button wire:click="addSection" variant="primary"
                    class="!bg-indigo-600 font-bold rounded-xl px-10 py-4 shadow-xl shadow-indigo-600/10">
                    {{ __('Create First Section') }}
                </flux:button>
            </div>
        @endforelse
    </div>
</div>
