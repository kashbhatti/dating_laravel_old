<?php

use App\Actions\Customer\SaveMainProfileAnswerAction;
use App\Enums\QuestionTypeEnum;
use App\Models\ProfileChoice;
use App\Models\ProfileQuestion;
use Livewire\Volt\Component;
use Livewire\Attributes\On;

new class extends Component {
    public int $questionId;
    public array $selectedChoices = [];
    public array $allChoiceIds = [];
    public bool $isDisabled = false;

    public function with(): array
    {
        $question = ProfileQuestion::query()
            ->where('id', $this->questionId)
            ->with([
                'profileChoices' => fn($q) => $q->orderBy('sort_order'),
                'profileChoices.profileAnswers' => fn($q) => $q
                    ->whereIn('id', $this->selectedChoices)
                    ->whereHasMorph('answerable', [ProfileChoice::class]),
            ])
            ->first();

        $this->allChoiceIds = $question->profileChoices->pluck('id')->all();

        return compact('question');
    }

    #[On('reset-pills')]
    public function resetPills(): void
    {
        $this->selectedChoices = [];
    }

    public function saveAnswer(int $choiceId): void
    {
        if (!$this->isDisabled) {
            if (!in_array($choiceId, $this->selectedChoices)) {
                $this->selectedChoices = array_unique(array_merge([$choiceId], $this->selectedChoices));
            } else {
                $this->selectedChoices = array_values(array_filter($this->selectedChoices, fn($id) => $id !== $choiceId));
            }

            $selectedChoices = $this->selectedChoices;
            $selectedChoicesRemove = [];

            if (empty($selectedChoices)) {
                $selectedChoices = $this->allChoiceIds;
            } else {
                $selectedChoicesRemove = array_values(array_diff($this->allChoiceIds, $selectedChoices));
            }

            $this->dispatch('filter-answers-updated', choicesAdd: $selectedChoices, choicesRemove: $selectedChoicesRemove);
        }
    }
}; ?>

<div class="flex flex-wrap gap-3 mt-2">
    @foreach ($question->profileChoices as $choice)
        @php
            $checked = in_array($choice->id, $selectedChoices);
        @endphp
        @if (!$isDisabled)
            <a href="javascript:void(0);"
               wire:click.debounce="saveAnswer({{ $choice->id }})"
               class="relative"
               wire:loading.class="pointer-events-none opacity-50"
               wire:target="saveAnswer">
        @endif
            <span
            @class([
                'text-sm font-medium px-3 py-1 rounded-full',
                'dark:hover:bg-gray-500 hover:bg-gray-300' => !$isDisabled,
                'bg-rose-600 hover:bg-rose-700 dark:hover:bg-rose-700 text-white dark:text-gray-300' => $checked,
                'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200' => !$checked,
            ])>
                    {{ $choice->name }}
            </span>
            <span wire:loading
                  wire:target="saveAnswer({{ $choice->id }})"
                  x-data="{show: false}"
                  x-init="setTimeout(() => { show = true }, 0); setTimeout(() => { show = false }, 500)"
                  x-show="show"
                  class="ml-1 inline-block">
                <svg class="animate-spin h-4 w-4 text-blue-500"
                     xmlns="http://www.w3.org/2000/svg"
                     fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </span>
            @if (!$isDisabled)
            </a>
           @endif
            @endforeach
</div>
