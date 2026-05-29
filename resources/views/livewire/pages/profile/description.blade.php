<?php

use App\Models\ProfileCategory;
use App\Models\ProfileQuestion;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Livewire\Volt\Component;

new class extends Component {

    public User $user;
    public $profileQuestions;
    public array $profileAnswers = [];
    public string $description = '';
    public ProfileQuestion $question;
    public ?int $sexual_preference = null;

    public function mount()
    {
        $this->user = Auth::user();

        $this->question = ProfileQuestion::whereSlug('my-description')
            ->with('profileAnswers', function ($query) {
                $query->where('user_id', $this->user->id);
            })
            ->select('id', 'name')->first();

        $this->description = $this->question->profileAnswers->first()?->answer ?? '';

        $this->profileQuestions = ProfileCategory::whereSlug('my-answers')
            ->with('profileQuestions')
            ->with('profileQuestions.profileAnswers', function ($query) {
                $query->where('user_id', $this->user->id);
            })
            ->first()->profileQuestions;

        $this->sexual_preference = is_null($this->user->profile->sexual_preference) ? 2 : $this->user->profile->sexual_preference;
    }

    public function saveDescription()
    {
        $validated = $this->validate([
            'description' => ['required', 'string', 'min:20', 'max:5000'],
        ]);

        $this->question->profileAnswers()->updateOrCreate(
            ['user_id' => $this->user->id],
            ['answer' => $validated['description']]
        );

        if ($this->sexual_preference === 2) {
            $this->sexual_preference = null;
        }
        $this->user->profile->sexual_preference = $this->sexual_preference;
        $this->user->profile->save();

        $this->sexual_preference = is_null($this->user->profile->sexual_preference) ? 2 : $this->user->profile->sexual_preference;

        Cache::forget('user.' . Auth::user()->id . '.sexual_preference');

        $this->dispatch('main-description-updated', userId: $this->user->id);

        Flux::toast(text: __('notification.description_saved'),
            variant: 'success');
    }
}; ?>

<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('ui.profile_description') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('ui.update_profile') }}
        </p>
    </header>

    <form wire:submit="saveDescription">
        <div class="max-w-2xl">
            <flux:textarea
                wire:model="description"
                label="{{ $question->name }}"
                rows="5"
            />
        </div>

        <div class="space-y-2 my-6 max-w-sm">
            <p>{{ __('ui.looking_for') }}</p>
            <flux:select variant="listbox" placeholder="{{ __('ui.select_sex') }}"
                         wire:model="sexual_preference"
                        wire:ignore>
                <flux:select.option value="1">
                    <div class="flex items-center gap-2">
                        <flux:icon.user-plus variant="mini" class="text-zinc-400"/>{{ __('ui.male') }}
                    </div>
                </flux:select.option>

                <flux:select.option value="0">
                    <div class="flex items-center gap-2">
                        <flux:icon.user-minus variant="mini" class="text-zinc-400"/>{{ __('ui.female') }}
                    </div>
                </flux:select.option>

                <flux:select.option value="2">
                    <div class="flex items-center gap-2">
                        <flux:icon.user variant="mini" class="text-zinc-400"/>{{ __('ui.everyone') }}
                    </div>
                </flux:select.option>
            </flux:select>
        </div>

        <div class="h-8 mt-4 mb-8">
            <flux:button type="submit" class="cursor-pointer" variant="primary"
                         color="zinc">{{ __('ui.save') }}</flux:button>
        </div>
    </form>

    <flux:accordion transition>
        <flux:accordion.item>
            <flux:accordion.heading>{{ __('ui.main_questions') }}</flux:accordion.heading>

            <flux:accordion.content>
                @forelse($profileQuestions as $question)
                    <livewire:pages.profile.components.main-question :key="$question->id" :$question
                                                                     :userId="$user->id"/>
                @empty
                    <span>{{ __('ui.empty_questions') }}</span>
                @endforelse
            </flux:accordion.content>
        </flux:accordion.item>

    </flux:accordion>

</section>
