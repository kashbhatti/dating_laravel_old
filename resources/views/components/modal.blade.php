@props([
    'name',
    'show' => false,
    'showButtons' => true,
    'showReset' => false,
    'showHeader' => true,
    'maxWidth' => '2xl',
    'title' => 'Modal Title',
    'footer' => null,
])

@php
    $maxWidth = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
    ][$maxWidth];
@endphp

<div
    x-data="{
        show: @js($show),
        focusables() {
            // All focusable element types...
            let selector = 'a, button, input:not([type=\'hidden\']), textarea, select, details, [tabindex]:not([tabindex=\'-1\'])'
            return [...$el.querySelectorAll(selector)]
                // All non-disabled elements...
                .filter(el => ! el.hasAttribute('disabled'))
        },
        firstFocusable() { return this.focusables()[0] },
        lastFocusable() { return this.focusables().slice(-1)[0] },
        nextFocusable() { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable() },
        prevFocusable() { return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable() },
        nextFocusableIndex() { return (this.focusables().indexOf(document.activeElement) + 1) % (this.focusables().length + 1) },
        prevFocusableIndex() { return Math.max(0, this.focusables().indexOf(document.activeElement)) -1 },
    }"
    x-init="$watch('show', value => {
        if (value) {
            document.body.classList.add('overflow-y-hidden');
            {{ $attributes->has('focusable') ? 'setTimeout(() => firstFocusable().focus(), 100)' : '' }}
        } else {
            document.body.classList.remove('overflow-y-hidden');
        }
    })"
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? show = false : null"
    x-on:close.stop="show = false"
    x-on:keydown.escape.window="show = false"
    x-on:keydown.tab.prevent="$event.shiftKey || nextFocusable().focus()"
    x-on:keydown.shift.tab.prevent="prevFocusable().focus()"
    x-show="show"
    class="flex items-center justify-center fixed inset-0 px-4 sm:px-0 z-50"
    style="display: {{ $show ? 'block' : 'none' }};"
>
    <div
        x-show="show"
        class="fixed inset-0 transform transition-all"
        x-on:click="show = false"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <div class="absolute inset-0 bg-gray-600 dark:bg-gray-900 opacity-80"></div>
    </div>

    <div
        x-show="show"
        class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 rounded-lg shadow-xl transform transition-all w-full {{ $maxWidth }} sm:mx-auto z-50 flex flex-col max-h-[90vh] my-[5vh]"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
    >
        @if ($showHeader)
            <div class="flex items-center justify-between bg-[#ededed] px-5 py-3 dark:bg-[#273346] sticky top-0 z-10 rounded-t-lg">
                <div class="text-lg font-bold">{{ $title }}</div>
                <button type="button" class="text-white-dark hover:text-dark hover:cursor-pointer" x-on:click="$dispatch('close-modal', '{{ $name }}')" title="{{ __('ui.close_modal') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        @endif
        <div class="p-6 w-full overflow-y-auto flex-1">
            {{ $slot }}
        </div>
        @if ($showButtons || $showReset || $footer)
            <div class="flex items-center justify-between bg-[#ededed] px-5 py-3 dark:bg-[#273346] sticky bottom-0 z-10 rounded-b-lg">
                <div class="flex items-center gap-2">
                    @if ($showReset)
                        <flux:button class="hover:cursor-pointer" wire:click="resetFilter" wire:loading.attr="disabled" icon="arrow-uturn-left">
                            {{ __('ui.reset') }}
                        </flux:button>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    @if ($footer)
                        {{ $footer }}
                    @endif
                    @if ($showButtons)
                        <flux:button class="hover:cursor-pointer" variant="primary" color="pink" wire:loading.attr="disabled" x-on:click="$dispatch('close-modal', '{{ $name }}')" icon="x-mark">
                            {{ __('ui.cancel') }}
                        </flux:button>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
