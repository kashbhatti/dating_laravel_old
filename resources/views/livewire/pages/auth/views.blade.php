<?php

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {

    public User $user;
    public $myViewsUnRead;
    public $myViewsRead;

    public function mount(): void
    {
        $this->user = Auth::user();
        $this->getMyViewsRead();
        $this->getMyViewsUnRead();
    }

    public function getMyViewsUnRead()
    {
        $this->myViewsUnRead = $this->user->viewedMe()->whereNull('read_at')->orderByPivot('created_at', 'desc')->get();
        foreach ($this->myViewsUnRead as $view) {
            $view->pivot->read_at = now();
            $view->pivot->save();
        }
    }

    public function getMyViewsRead()
    {
        $this->myViewsRead = $this->user->viewedMe()->whereNotNull('read_at')->orderByPivot('created_at', 'desc')->get();
    }

    public function viewProfile(int $memberId)
    {
        $this->redirectIntended(default: route('member.profile', ['member' => $memberId] , false), navigate: true);
    }

}; ?>
<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('ui.views') }}
        </h2>
    </x-slot>

    <div class="py-12 flex justify-center max-w-7xl sm:px-6 lg:px-8 w-full mx-auto">
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl w-full ring-1 ring-gray-300 dark:ring-gray-900">
            <div class="p-6 text-gray-900 dark:text-gray-100 flex flex-col sm:flex-row justify-center">
                <div class="w-full">
                    <h2 class="text-2xl font-semibold mb-4">{{ __('ui.members_viewed_me') }}</h2>
                    @if($this->myViewsUnRead->isEmpty() && $this->myViewsRead->isEmpty())
                        <p class="text-gray-600">{{ __('ui.no_views') }}</p>
                    @else
                        <div class="space-y-8">
                            <div class="space-y-4">
                                @if ($this->myViewsUnRead->isNotEmpty())
                                    <p>{{ __('New Views') }}</p>
                                @endif
                                @foreach($this->myViewsUnRead as $view)
                                    @php
                                        $sm = null;
                                        if (filled($view->primaryImage()->first())) {
                                            $sm = $view->primaryImage()->first()->getFirstMediaUrl('profile_images', 'sm') ?: asset('images/placeholder.png');
                                        }
                                    @endphp
                                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-0 items-center mb-4 p-4 dark:bg-gray-700 bg-gray-200 rounded-lg">
                                        @if (isset($sm))
                                            <a href="{{ route('member.profile', ['member' => $view->id]) }}" wire:navigate><img src="{{ $sm }}" alt="{{ $view->first_name }}" class="w-16 h-16 rounded-full object-cover mr-4" /></a>
                                        @endif
                                        <div class="text-center sm:text-left">
                                            <p class="font-medium text-lg">{{ $view->first_name }}</p>
                                            @php
                                                $string = str_replace(':date', $view->pivot->created_at->format('F j, Y'), __('ui.viewed_when'));
                                            @endphp
                                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $string }}</p>
                                        </div>

                                        <div class="flex sm:ml-auto space-x-2 items-center">
                                            <flux:button variant="primary" color="sky" class="hover:cursor-pointer" icon="user"
                                                         wire:click="viewProfile({{ $view->id }})">{{ __('ui.view_profile') }}</flux:button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if ($this->myViewsUnRead->isNotEmpty())
                                <flux:separator />
                            @endif
                            <div class="space-y-4">
                                @foreach($this->myViewsRead as $view)
                                    @php
                                        $sm = null;
                                        if (filled($view->primaryImage()->first())) {
                                            $sm = $view->primaryImage()->first()->getFirstMediaUrl('profile_images', 'sm') ?: asset('images/placeholder.png');
                                        }
                                    @endphp
                                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-0 items-center mb-4 p-4 dark:bg-gray-700 bg-gray-200 rounded-lg">
                                        @if (isset($sm))
                                            <a href="{{ route('member.profile', ['member' => $view->id]) }}" wire:navigate><img src="{{ $sm }}" alt="{{ $view->first_name }}" class="w-16 h-16 rounded-full object-cover mr-4" /></a>
                                        @endif
                                        <div class="text-center sm:text-left">
                                            <p class="font-medium text-lg">{{ $view->first_name }}</p>
                                            @php
                                                $string = str_replace(':date', $view->pivot->created_at->format('F j, Y'), __('ui.viewed_when'));
                                            @endphp
                                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $string }}</p>
                                        </div>

                                        <div class="flex sm:ml-auto space-x-2 items-center">
                                            <flux:button variant="primary" color="sky" class="hover:cursor-pointer" icon="user"
                                                         wire:click="viewProfile({{ $view->id }})">{{ __('ui.view_profile') }}</flux:button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
