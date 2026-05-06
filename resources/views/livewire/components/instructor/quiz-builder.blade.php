<div class="space-y-6">
    <!-- Quiz Settings -->
    <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm p-6">
        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Quiz Settings</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <flux:input wire:model="title" label="Quiz Title" placeholder="e.g. Chapter 1 Assessment" required />

            <flux:input wire:model="time_limit" type="number" label="Time Limit (minutes)"
                placeholder="Leave empty for no limit" />

            <flux:input wire:model="passing_score" type="number" label="Passing Score (%)" min="0"
                max="100" required />

            <flux:input wire:model="max_attempts" type="number" label="Max Attempts"
                placeholder="Leave empty for unlimited" />
        </div>

        <flux:textarea wire:model="description" label="Description" rows="3"
            placeholder="Optional instructions for students..." class="mt-4" />

        <div class="mt-4 flex justify-end">
            <flux:button wire:click="saveQuiz" variant="primary" class="!bg-indigo-600">
                Save Quiz Settings
            </flux:button>
        </div>
    </div>

    <!-- Questions List -->
    <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Questions</h3>
            <flux:button wire:click="addQuestion" variant="primary" icon="plus" class="!bg-indigo-600">
                Add Question
            </flux:button>
        </div>

        @if (count($questions) === 0)
            <div class="text-center py-12 text-slate-500">
                <p>No questions yet. Click "Add Question" to get started.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($questions as $index => $question)
                    <div class="border border-slate-200 dark:border-zinc-700 rounded-xl p-4">
                        @if ($editingQuestionIndex === $index)
                            <!-- Edit Mode -->
                            <div class="space-y-4">
                                <flux:input wire:model="questions.{{ $index }}.question_text"
                                    label="Question {{ $index + 1 }}" placeholder="Enter your question..."
                                    required />

                                <div class="grid grid-cols-2 gap-4">
                                    <flux:field>
                                        <flux:label>Question Type</flux:label>
                                        <flux:select wire:model="questions.{{ $index }}.type">
                                            <option value="multiple_choice">Multiple Choice</option>
                                            <option value="boolean">True/False</option>
                                        </flux:select>
                                    </flux:field>

                                    <flux:input wire:model="questions.{{ $index }}.points" type="number"
                                        label="Points" min="1" required />
                                </div>

                                <!-- Options -->
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between">
                                        <flux:label>Answer Options</flux:label>
                                        <flux:button wire:click="addOption({{ $index }})" size="sm"
                                            variant="ghost">
                                            + Add Option
                                        </flux:button>
                                    </div>

                                    @foreach ($question['options'] as $optIndex => $option)
                                        <div class="flex items-center gap-2">
                                            <flux:checkbox
                                                wire:model="questions.{{ $index }}.options.{{ $optIndex }}.is_correct" />
                                            <flux:input
                                                wire:model="questions.{{ $index }}.options.{{ $optIndex }}.option_text"
                                                placeholder="Option {{ $optIndex + 1 }}" class="flex-1" />
                                            @if (count($question['options']) > 2)
                                                <flux:button
                                                    wire:click="removeOption({{ $index }}, {{ $optIndex }})"
                                                    variant="ghost" size="sm" icon="trash"
                                                    class="!text-red-500" />
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                <div class="flex justify-end gap-2">
                                    <flux:button wire:click="$set('editingQuestionIndex', null)" variant="ghost">
                                        Cancel
                                    </flux:button>
                                    <flux:button wire:click="saveQuestion({{ $index }})" variant="primary"
                                        class="!bg-indigo-600">
                                        Save Question
                                    </flux:button>
                                </div>
                            </div>
                        @else
                            <!-- View Mode -->
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h4 class="font-bold text-slate-900 dark:text-white">
                                        {{ $index + 1 }}. {{ $question['question_text'] ?: 'Untitled Question' }}
                                    </h4>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ ucfirst(str_replace('_', ' ', $question['type'])) }} •
                                        {{ $question['points'] }} point(s)
                                    </p>
                                    <div class="mt-2 space-y-1">
                                        @foreach ($question['options'] as $option)
                                            <div class="text-sm flex items-center gap-2">
                                                @if ($option['is_correct'])
                                                    <flux:icon name="check-circle" class="size-4 text-emerald-500" />
                                                @else
                                                    <flux:icon name="x-circle" class="size-4 text-slate-300" />
                                                @endif
                                                <span
                                                    class="{{ $option['is_correct'] ? 'text-emerald-600 font-medium' : 'text-slate-600' }}">
                                                    {{ $option['option_text'] }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <flux:button wire:click="$set('editingQuestionIndex', {{ $index }})"
                                        variant="ghost" size="sm" icon="pencil" />
                                    <flux:button wire:click="deleteQuestion({{ $index }})" variant="ghost"
                                        size="sm" icon="trash" class="!text-red-500"
                                        onclick="confirm('Delete this question?') || event.stopImmediatePropagation()" />
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    @if (session()->has('message'))
        <div
            class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 p-4 rounded-xl">
            <p class="text-sm text-emerald-800 dark:text-emerald-400 font-medium">{{ session('message') }}</p>
        </div>
    @endif
</div>
