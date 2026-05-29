<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {
    public function getLikesProperty()
    {
        return auth()->user()->likesMe()->whereNull('read_at')->count();
    }

    public function getViewsProperty()
    {
        return auth()->user()->viewedMe()->whereNull('read_at')->count();
    }
}; ?>

<div class="min-h-screen">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('ui.dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 flex justify-center w-full">
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl w-full md:w-2/3 sm:mx-12 md:mx-0">
            <div class="p-6 text-gray-900 dark:text-gray-100 flex flex-col justify-center ring-1 ring-gray-300 dark:ring-gray-900">
                <div class="flex items-center m-4 p-4 dark:bg-gray-700 bg-gray-200 rounded-lg">
                    @php
                        $string = str_replace(':number', $this->views, __('ui.new_views'));
                    @endphp
                    👀&nbsp;<a class="text-lg font-medium hover:underline" href="{{ route('views') }}" wire:navigate>{{ __('ui.views') }}</a>&nbsp;- {{ $string }}
                </div>
                @php
                    $string = str_replace(':number', $this->likes, __('ui.new_likes'));
                @endphp
                <div class="flex items-center m-4 p-4 dark:bg-gray-700 bg-gray-200 rounded-lg">
                    ❤️&nbsp;<a class="text-lg font-medium hover:underline" href="{{ route('likes') }}" wire:navigate>{{ __('ui.likes') }}</a>&nbsp;- {{ $string }}
                </div>
            </div>
        </div>
    </div>
</div>
