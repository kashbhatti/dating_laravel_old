<?php

use Flux\Flux;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public bool $isSubscribed = false;
    public bool $isVerified = false;

    public function mount()
    {
        $this->isSubscribed = Auth::user()->profile->is_subscribed;
        $this->isVerified = Auth::user()->profile->is_verified;
    }

    public function subscribe()
    {
        Auth::user()->profile->is_subscribed = 1;
        Auth::user()->profile->save();
        $this->isSubscribed = true;

        Flux::toast(
            text: __('notification.successfully_subscribed'),
            variant: 'success'
        );
    }

    public function verify()
    {
        Auth::user()->profile->is_verified = 1;
        Auth::user()->profile->save();
        $this->isVerified = true;

        Flux::toast(
            text: __('notification.successfully_verified'),
            variant: 'success'
        );
    }
}; ?>
<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('ui.subscription') }}
        </h2>

        <p class="mt-1 mb-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("ui.complete_subscription") }}
        </p>

        <p class="mt-1 mb-3 text-sm italic text-gray-600 dark:text-gray-400">
            {{ __("ui.live_system_stripe") }}
        </p>
    </header>

    @if (!$isSubscribed)
        <flux:button variant="primary" color="sky" class="hover:cursor-pointer mr-2" icon="user"
                     wire:click="subscribe()">{{ __('ui.subscribe') }}</flux:button>
    @else
        <p class="mt-1 mb-3 text-sm italic text-green-600 dark:text-green-400">
            {{ __('ui.you_subscribed') }}
        </p>
    @endif
    @if (!$isVerified)
        <flux:button variant="primary" color="sky" class="hover:cursor-pointer" icon="user"
                     wire:click="verify()">{{ __('ui.verify') }}</flux:button>
    @else
        <p class="mt-1 mb-3 text-sm italic text-green-600 dark:text-green-400">
            {{ __('ui.you_verified') }}
        </p>
    @endif
</section>
