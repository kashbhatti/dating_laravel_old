<?php

use App\Enums\PostTypeEnum;
use App\Livewire\Actions\Logout;
use App\Models\Category;
use App\Models\Language;
use App\Models\Post;
use Livewire\Volt\Component;

new class extends Component {
    public $languages;
    public ?Category $category = null;
    public ?Post $post = null;
    public bool $showBlog = false;

    public function mount()
    {
        $this->getLanguages();
        $this->showBlog = filled(Post::query()->where('post_type', PostTypeEnum::BLOG)->first());
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }

    public function getLanguages()
    {
        $this->languages = Cache::remember('languages.active', now()->addWeek(), fn() => Language::whereIsActive(true)->get());
    }

    /**
     * Set the application locale.
     */
    public function setLocale(string $locale): void
    {
        app()->setLocale($locale);
        session(['locale' => $locale]);

        if (auth()->check()) {
            $user = auth()->user();
            $user->locale = $locale;
            $user->save();
        }

        // Refresh the page to apply the new locale
        $this->js('window.location.reload()');
    }

    public function getCurrentLocaleImagePathProperty(): string
    {
        $currentLocale = app()->getLocale();

        foreach ($this->languages as $language) {
            if ($language->locale === $currentLocale) {
                return $language->getFirstMediaUrl('flags', 'sm') ?: '';
            }
        }

        return '';
    }

    /**
     * Get the current locale display name.
     */
    public function getCurrentLocaleNameProperty(): string
    {
        $currentLocale = app()->getLocale();

        foreach ($this->languages as $language) {
            if ($language->locale === $currentLocale) {
                return substr($language->name, 0, strpos($language->name, ' - ')) ?: $language->name;
            }
        }

        return 'English';
    }

    public function getCategoriesProperty()
    {
        return Cache::remember('categories.menu', now()->addWeek(), fn() => Category::whereShowInMenu(true)->orderBy('sort_order')->get());
    }

    public function getPostsProperty()
    {
        return Cache::remember('posts.menu', now()->addWeek(), fn() => Post::whereShowInMenu(true)->where('post_type', PostTypeEnum::PAGE)->orderBy('sort_order')->get());
    }

}; ?>

<nav x-data="{ open: false }"
     class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700 sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" wire:navigate title="{{ __('ui.dashboard') }}">
                        <img src="{{ asset('images/logo-header.png') }}" alt="{{ __('Dating App Logo') }}" class="w-12">
                    </a>
                </div>
                <!-- Navigation Links -->
                <div class="hidden space-x-4 lg:space-x-6 sm:-my-px sm:ms-4 md:ms-6 lg:ms-8 md:flex">
                    @auth
                        <x-nav-link :href="route('discover')" :active="request()->routeIs('discover')" wire:navigate>
                            🙂&nbsp;{{ __('ui.discover') }}
                        </x-nav-link>
                        <x-nav-link :href="route('search')" :active="request()->routeIs('search')" wire:navigate>
                            🔎&nbsp;{{ __('ui.search') }}
                        </x-nav-link>
                        <x-nav-link :href="route('messages')" :active="request()->routeIs('messages')" wire:navigate>
                            💬&nbsp;{{ __('ui.messages') }}
                        </x-nav-link>
                        <x-nav-link :href="route('likes')" :active="request()->routeIs('likes')" wire:navigate>
                            🩷&nbsp;{{ __('ui.likes') }}
                        </x-nav-link>
                        <x-nav-link :href="route('views')" :active="request()->routeIs('views')" wire:navigate>
                            👀&nbsp;{{ __('ui.views') }}
                        </x-nav-link>
                    @endauth
                    @guest
                        <x-nav-link :href="route('login')" :active="request()->routeIs('login')" wire:navigate>
                            🔐&nbsp;{{ __('ui.login') }}
                        </x-nav-link>
                        @if ($showBlog)
                            <x-nav-link :href="route('blog')" :active="request()->routeIs('blog')" wire:navigate>
                                📄&nbsp;{{ __('ui.blog') }}
                            </x-nav-link>
                        @endif
                        @foreach ($this->categories as $categoryItem)
                            <x-nav-link
                                :href="route('category', ['category' => $categoryItem->id, 'slug' => $categoryItem->slug])"
                                :active="request()->routeIs('category') && $this->category?->id === $categoryItem->id"
                                wire:navigate>
                                {{ $categoryItem->name }}
                            </x-nav-link>
                        @endforeach
                        @foreach ($this->posts as $postItem)
                            <x-nav-link
                                :href="route('page', ['post' => $postItem->id, 'permalink' => $postItem->permalink])"
                                :active="request()->routeIs('post') && $this->post?->id === $postItem->id"
                                wire:navigate>
                                {{ $postItem->title }}
                            </x-nav-link>
                        @endforeach
                    @endguest
                </div>
            </div>

            <!-- Account Dropdown -->
            @auth()
                <div class="flex items-center ms-6">
                    <div class="flex h-full items-center ms-1">
                        <flux:button x-data x-on:click="$flux.dark = ! $flux.dark" icon="moon" title="Toggle Dark Mode"
                                     variant="subtle" aria-label="Toggle dark mode"/>
                    </div>
                    <!-- Locale Dropdown -->
                    <x-dropdown align="right" width="60">
                        <x-slot name="trigger">
                            <button
                                class="cursor-pointer inline-flex items-center px-2 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                @if ($this->currentLocaleImagePath)
                                    <img src="{{ $this->currentLocaleImagePath }}" alt="Locale"
                                         class="h-5 w-5 rounded-full object-cover"/>
                                @endif
                                <span class="ml-1 max-w-32">{{ $this->currentLocaleName }}</span>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            @foreach ($this->languages as $language)
                                <button wire:click="setLocale('{{ $language->locale }}')" class="w-full text-start">
                                    <x-dropdown-link class="flex items-center justify-between">
                                        @php
                                            $sm = Cache::remember(key: "flag_$language->id", ttl: now()->addWeek(), callback: fn() => $language->getFirstMediaUrl('flags', 'sm') ?: '');
                                        @endphp
                                        @if (!empty($sm))
                                            <img src="{{ $sm }}" alt="Locale"
                                                 class="h-5 w-5 rounded-full object-cover"/>
                                        @endif
                                        <span>{{ $language->name }}</span>
                                        @if (app()->getLocale() === $language->locale)
                                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                      d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                      clip-rule="evenodd"/>
                                            </svg>
                                        @endif
                                    </x-dropdown-link>
                                </button>
                            @endforeach
                        </x-slot>
                    </x-dropdown>
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="cursor-pointer inline-flex items-center px-2 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name"
                                     x-on:profile-updated.window="name = $event.detail.name"></div>
                                <flux:icon.user variant="solid"/>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile')">
                                {{ __('ui.profile') }}
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('account')" wire:navigate>
                                {{ __('ui.account') }}
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('blocks')" wire:navigate>
                                {{ __('ui.blocks') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <button wire:click="logout" class="w-full text-start hover:cursor-pointer">
                                <x-dropdown-link>
                                    {{ __('ui.logout') }}
                                </x-dropdown-link>
                            </button>
                        </x-slot>
                    </x-dropdown>
                    <!-- Hamburger -->
                    <div class="-me-2 flex items-center md:hidden">
                        <button @click="open = ! open"
                                @click.outside="open = false"
                                class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                      stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 6h16M4 12h16M4 18h16"/>
                                <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                      stroke-linecap="round"
                                      stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @else
                <div class="flex items-center sm:ms-6">
                    <div class="flex h-full items-center ms-1">
                        <flux:button x-data x-on:click="$flux.dark = ! $flux.dark" icon="moon" title="Toggle Dark Mode"
                                     variant="subtle" aria-label="Toggle dark mode"/>
                    </div>
                    <!-- Locale Dropdown -->
                    <x-dropdown align="right" width="60">
                        <x-slot name="trigger">
                            <button
                                class="cursor-pointer inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                @if ($this->currentLocaleImagePath)
                                    <img src="{{ $this->currentLocaleImagePath }}" alt="Locale"
                                         class="h-5 w-5 rounded-full object-cover"/>
                                @endif
                                <span class="ml-1 truncate max-w-32">{{ $this->currentLocaleName }}</span>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            @foreach ($this->languages as $language)
                                <button wire:click="setLocale('{{ $language['locale'] }}')" class="w-full text-start">
                                    <x-dropdown-link class="flex items-center justify-between">
                                        @php
                                            $sm = Cache::remember(key: "flag_$language->id", ttl: now()->addWeek(), callback: fn() => $language->getFirstMediaUrl('flags', 'sm') ?: '');
                                        @endphp
                                        @if (!empty($sm))
                                            <img src="{{ $sm }}" alt="Locale"
                                                 class="h-5 w-5 rounded-full object-cover"/>
                                        @endif
                                        <span>{{ $language['name'] }}</span>
                                        @if (app()->getLocale() === $language['locale'])
                                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                      d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                      clip-rule="evenodd"/>
                                            </svg>
                                        @endif
                                    </x-dropdown-link>
                                </button>
                            @endforeach
                        </x-slot>
                    </x-dropdown>
                    <!-- Hamburger -->
                    <div class="-me-2 flex items-center md:hidden">
                        <button @click="open = ! open"
                                @click.outside="open = false"
                                class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                      stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 6h16M4 12h16M4 18h16"/>
                                <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                      stroke-linecap="round"
                                      stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endauth
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden">
        @auth
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                                       wire:navigate>
                    🏠&nbsp;{{ __('ui.dashboard') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('discover')" :active="request()->routeIs('discover')" wire:navigate>
                    🙂&nbsp;{{ __('ui.discover') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('search')" :active="request()->routeIs('search')" wire:navigate>
                    🔎&nbsp;{{ __('ui.search') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('messages')" :active="request()->routeIs('messages')" wire:navigate>
                    💬&nbsp;{{ __('ui.messages') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('likes')" :active="request()->routeIs('likes')" wire:navigate>
                    🩷&nbsp;{{ __('ui.likes') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('views')" :active="request()->routeIs('views')" wire:navigate>
                    👀&nbsp;{{ __('ui.views') }}
                </x-responsive-nav-link>
            </div>
        @endauth
        @guest
            <div class="pt-2 pb-3 space-y-1 border-t border-gray-200 dark:border-gray-600">
                <x-responsive-nav-link :href="route('login')" :active="request()->routeIs('login')" wire:navigate>
                    🔐&nbsp;{{ __('ui.login') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')" wire:navigate>
                    📝&nbsp;{{ __('ui.register') }}
                </x-responsive-nav-link>
            </div>

            <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
                <div class="mt-3 space-y-1">

                    <x-responsive-nav-link :href="route('blog')" :active="request()->routeIs('blog')" wire:navigate>
                        📄&nbsp;{{ __('ui.blog') }}
                    </x-responsive-nav-link>

                    @foreach ($this->categories as $categoryItem)
                        <x-responsive-nav-link
                            :href="route('category', ['category' => $categoryItem->id, 'slug' => $categoryItem->slug])"
                            :active="request()->routeIs('category') && $this->category?->id === $categoryItem->id"
                            wire:navigate>
                            {{ $categoryItem->name }}
                        </x-responsive-nav-link>
                    @endforeach
                    @foreach ($this->posts as $postItem)
                        <x-responsive-nav-link
                            :href="route('post', ['post' => $postItem->id, 'permalink' => $postItem->permalink])"
                            :active="request()->routeIs('post') && $this->post?->id === $postItem->id" wire:navigate>
                            {{ $postItem->title }}
                        </x-responsive-nav-link>
                    @endforeach
                </div>
            </div>
        @endguest
    </div>
</nav>
