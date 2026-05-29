<?php

use App\Models\ProfileAnswer;
use App\Models\ProfileChoice;
use App\Models\ProfileQuestion;
use Livewire\Attributes\On;
use Livewire\Volt\Component;

new class extends Component {
    public ProfileQuestion $question;
    public array $selectedChoices = [];
    public array $allChoiceIds = [];
    public bool $isDisabled = false;

    public function mount()
    {
        $this->allChoiceIds = $this->question->profileChoices->pluck('id')->all();
    }

    #[On('reset-pills')]
    public function resetPills(): void
    {
        $this->selectedChoices = [];
    }

    public function updatedSelectedChoices()
    {
        if (!$this->isDisabled) {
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

<div class="max-w-sm">
    <flux:pillbox multiple searchable placeholder="{{ $question->name }}" id="select-{{ $question->id }}"
                  disabled="{{ $isDisabled ? 'true' : 'false' }}"
                  :class="$isDisabled ? 'pointer-events-none opacity-60' : ''"
                  wire:key="select-{{ $question->id }}" wire:model.live.debounce.500ms="selectedChoices">
        @foreach ($question->profileChoices as $choice)
            <flux:pillbox.option value="{{ $choice->id }}">{{ $choice->name }}</flux:pillbox.option>
        @endforeach
    </flux:pillbox>
</div>
