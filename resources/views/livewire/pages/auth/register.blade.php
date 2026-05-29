<?php

use App\Actions\Customer\RegisterAction;
use App\DataTransferObjects\ProfileDto;
use App\Enums\RoleEnum;
use App\Models\Profile;
use App\Models\User;
use App\Notifications\NewRegistration;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Flux\Flux;

new #[Layout('layouts.guest')] class extends Component {
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public ?Carbon $dob = null;

    public function mount()
    {
        if (!session('profile_data')) {
            $this->redirect(route('home', absolute: false), navigate: true);
        }
    }

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'dob' => ['required', 'date', 'before:-18 years'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $locale = app()->getLocale() ?? config('app.locale');
        $validated['locale'] = $locale;

        $action = new RegisterAction();
        $user = $action->handle($validated, $profileValidated = session('profile_data'));

        if (filled($user)) {
            $user->notify(new NewRegistration($user));

            Flux::toast(text: __('notification.redirecting'),
                heading: __('notification.account_created'),
                variant: 'success');

            $this->redirect(route('discover', absolute: false), navigate: true);
        } else {
            Flux::toast(text: __('notification.account_error'),
                heading: __('notification.registration_failed'),
                variant: 'danger');
        }
    }
}; ?>

<div>
    <form wire:submit="register">
        <!-- Name -->
        <div>
            <x-input-label for="first_name" :value="__('ui.first_name')"/>
            <x-text-input wire:model="first_name" id="first_name" class="block mt-1 w-full" type="text"
                          name="first_name" required autofocus autocomplete="first_name"/>
            <x-input-error :messages="$errors->get('first_name')" class="mt-2"/>
        </div>

        <div class="mt-4">
            <x-input-label for="last_name" :value="__('ui.last_name')"/>
            <x-text-input wire:model="last_name" id="last_name" class="block mt-1 w-full" type="text" name="last_name"
                          required autofocus autocomplete="last_name"/>
            <x-input-error :messages="$errors->get('last_name')" class="mt-2"/>
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('ui.email')"/>
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required
                          autocomplete="username"/>
            <x-input-error :messages="$errors->get('email')" class="mt-2"/>
        </div>

        <!-- Dob -->
        <div class="mt-4">
            <x-input-label for="dob" :value="__('ui.dob')"/>

            <flux:date-picker wire:model="dob" selectable-header>
                <x-slot name="trigger">
                    <flux:date-picker.input/>
                </x-slot>
            </flux:date-picker>

            <x-input-error :messages="$errors->get('dob')" class="mt-2"/>
        </div>

        <!-- Password -->
        <div class="mt-4" x-data="{ show: false }">
            <x-input-label for="password" :value="__('ui.password')"/>

            <div class="relative mt-1">
                <x-text-input wire:model="password" id="password" class="block mt-1 w-full"
                              x-bind:type="show ? 'text' : 'password'"
                              name="password"
                              required autocomplete="new-password"/>

                <button type="button"
                        @click="show = !show"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 cursor-pointer">
                    <!-- Eye icon (visible when password is hidden) -->
                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <!-- Eye-off icon (visible when password is shown) -->
                    <svg x-show="show" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2"/>
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('ui.confirm_password')"/>

            <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full"
                          type="password"
                          name="password_confirmation" required autocomplete="new-password"/>

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2"/>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
               href="{{ route('login') }}" wire:navigate>
                {{ __('ui.already_registered') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('ui.register') }}
            </x-primary-button>
        </div>
    </form>
</div>
