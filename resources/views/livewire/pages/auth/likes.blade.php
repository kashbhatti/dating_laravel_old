<?php

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {

    public User $user;

    public function mount(): void
    {
        $this->user = Auth::user();
    }

    public function getMyLikesProperty()
    {
        return $this->user
            ->likes()
            ->blocked()
            ->orderByPivot('created_at', 'desc')->get();
    }

    public function getLikesMeProperty()
    {
        $likes = $this->user
            ->likesMe()
            ->blocked()
            ->orderByPivot('created_at', 'desc')
            ->get();

        foreach ($likes as $like) {
            if ($like->pivot->read_at === null) {
                $like->pivot->read_at = now();
                $like->pivot->save();
            }
        }

        return $likes;
    }

    public function getMutualLikesProperty()
    {
        return $this->user
            ->reciprocalLikes()
            ->blocked() //exclude blocked members
            ->get();
    }

    public function message()
    {
        $this->redirectIntended(default: route('messages', absolute: false), navigate: true);
    }

    public function viewProfile(int $memberId)
    {
        $this->redirectIntended(default: route('member.profile', ['member' => $memberId] , false), navigate: true);
    }

    public function block(int $memberId)
    {
        $user = User::findOrFail($memberId);
        if (!Auth::user()->hasBlocked($user)) {
            Auth::user()->blocks()->attach($memberId);
        }

        Flux::toast(
            text: __('notification.blocked', ['name' => $user->first_name]),
            variant: 'success'
        );
    }

}; ?>
<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('ui.likes') }}
        </h2>
    </x-slot>

    <div class="py-12 flex justify-center max-w-7xl sm:px-6 lg:px-8 w-full mx-auto">
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl w-full ring-1 ring-gray-300 dark:ring-gray-900">
            <div class="p-6 text-gray-900 dark:text-gray-100 flex flex-col sm:flex-row justify-center">
                <div class="w-full">
                    <flux:tab.group>
                        <flux:tabs variant="segmented">
                            <flux:tab name="liked_me">Liked Me</flux:tab>
                            <flux:tab name="likes">I Liked</flux:tab>
                            <flux:tab name="mutual">Mutual Likes</flux:tab>
                        </flux:tabs>
                        <flux:tab.panel name="liked_me">
                            @forelse($this->likesMe as $like)
                                @php
                                    $sm = null;
                                    if (filled($like->primaryImage()->first())) {
                                        $sm = $like->primaryImage()->first()->getFirstMediaUrl('profile_images', 'sm') ?: asset('images/placeholder.png');
                                    }
                                @endphp
                                <div class="flex flex-col sm:flex-row gap-2 sm:gap-0 items-center mb-4 p-4 dark:bg-gray-700 bg-gray-200 rounded-lg">
                                    @if ($sm)
                                        <img src="{{ $sm }}" alt="{{ $like->first_name }}" class="w-16 h-16 rounded-full object-cover mr-4">
                                    @endif
                                    <div class="text-center sm:text-left">
                                        <p class="font-medium text-lg">{{ $like->first_name }}</p>
                                        @php
                                            $string = str_replace(':date', $like->pivot->created_at->format('F j, Y'), __('ui.liked_when'));
                                        @endphp
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $string }}</p>
                                    </div>
                                    <div class="flex sm:ml-auto space-x-2 items-center">
                                        <flux:button variant="primary" color="sky" class="hover:cursor-pointer" icon="user"
                                                     wire:click="viewProfile({{ $like->id }})">{{ __('ui.view_profile') }}</flux:button>
                                        <flux:button variant="primary" color="yellow" class="hover:cursor-pointer" icon="exclamation-triangle"
                                                     wire:click="block({{ $like->id }})">{{ __('ui.block') }}</flux:button>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-600">{{ __('ui.no_one_liked') }}</p>
                            @endforelse
                        </flux:tab.panel>
                        <flux:tab.panel name="likes">
                            @forelse($this->myLikes as $like)
                                @php
                                    $sm = null;
                                    if (filled($like->primaryImage()->first())) {
                                        $sm = $like->primaryImage()->first()->getFirstMediaUrl('profile_images', 'sm') ?: asset('images/placeholder.png');
                                    }
                                @endphp
                                <div class="flex flex-col sm:flex-row gap-2 sm:gap-0 items-center mb-4 p-4 dark:bg-gray-700 bg-gray-200 rounded-lg">
                                    @if ($sm)
                                        <img src="{{ $sm }}" alt="{{ $like->first_name }}" class="w-16 h-16 rounded-full object-cover mr-4">
                                    @endif
                                    <div class="text-center sm:text-left">
                                        <p class="font-medium text-lg">{{ $like->first_name }}</p>
                                        @php
                                            $string = str_replace(':date', $like->pivot->created_at->format('F j, Y'), __('ui.you_liked_when'));
                                        @endphp
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $string }}</p>
                                    </div>
                                    <div class="flex sm:ml-auto space-x-2 items-center">
                                        <flux:button variant="primary" color="sky" class="hover:cursor-pointer" icon="user"
                                                     wire:click="viewProfile({{ $like->id }})">{{ __('ui.view_profile') }}</flux:button>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-600">{{ __('ui.no_likes') }}</p>
                            @endforelse
                        </flux:tab.panel>
                        <flux:tab.panel name="mutual">
                            @forelse($this->mutualLikes as $like)
                                @php
                                    $sm = null;
                                    if (filled($like->primaryImage()->first())) {
                                        $sm = $like->primaryImage()->first()->getFirstMediaUrl('profile_images', 'sm') ?: asset('images/placeholder.png');
                                    }
                                @endphp
                                <div class="flex flex-col sm:flex-row gap-2 sm:gap-0 items-center mb-4 p-4 dark:bg-gray-700 bg-gray-200 rounded-lg">
                                    @if ($sm)
                                        <img src="{{ $sm }}" alt="{{ $like->first_name }}" class="w-16 h-16 rounded-full object-cover mr-4">
                                    @endif
                                    <div class="text-center sm:text-left">
                                        <p class="font-medium text-lg">{{ $like->first_name }}</p>
                                        @php
                                            $string = str_replace(':date', $like->created_at->format('F j, Y'), __('ui.liked_when'));
                                        @endphp
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $string }}</p>
                                    </div>
                                    <div class="flex flex-col gap-3 sm:gap-0 sm:flex-row sm:ml-auto space-x-2 items-center">
                                        <flux:button variant="primary" color="sky" class="hover:cursor-pointer" icon="user"
                                                     wire:click="viewProfile({{ $like->id }})">{{ __('ui.view_profile') }}</flux:button>
                                        <flux:button variant="primary" color="lime" class="hover:cursor-pointer" icon="chat-bubble-oval-left-ellipsis"
                                                     wire:click="message">{{ __('ui.message') }}</flux:button>
                                        <flux:button variant="primary" color="yellow" class="hover:cursor-pointer" icon="exclamation-triangle"
                                                     wire:click="block({{ $like->id }})">{{ __('ui.block') }}</flux:button>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-600">No one has liked your profile yet.</p>
                            @endforelse
                        </flux:tab.panel>
                    </flux:tab.group>
                </div>
            </div>
        </div>
    </div>
</div>
