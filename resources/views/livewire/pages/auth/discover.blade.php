<div x-data="{
        images: @entangle('images'),
        splide: null,
        init() {
            this.$nextTick(() => {
                this.splide = new Splide(this.$refs.splide, { perPage: 1, rewind: true });
                this.splide.mount();

                this.$watch('images', () => {
                    this.splide?.destroy(true);
                    this.$nextTick(() => {
                        this.splide = new Splide(this.$refs.splide, { perPage: 1, rewind: true });
                        this.splide.mount();
                    });
                });
            });
        },
    }">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('ui.discover') }}
        </h2>
    </x-slot>

    <div class="py-12 flex justify-center max-w-7xl sm:px-6 lg:px-8 w-full mx-auto">
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl w-full ring-1 ring-gray-300 dark:ring-gray-900">
            <div class="p-6 text-gray-900 dark:text-gray-100 flex flex-col sm:flex-row justify-center">
                @if (filled($member))
                <section wire:ignore x-ref="splide" class="splide px-14 w-full sm:w-1/2" aria-label="Member Images"
                         wire:key="splide-{{ data_get($member, 'id', 'none') }}">
                    <div class="splide__track">
                        <ul class="splide__list">
                            @forelse ($images as $idx => $image)
                                <li class="splide__slide flex flex-col items-center justify-center pb-8"
                                    wire:key="slide-{{ $member->id }}-{{ $idx }}">
                                    <img src="{{ $image['sm'] }}"
                                         alt="placeholder image"
                                         class="rounded-2xl">
                                </li>
                            @empty
                            @endforelse
                        </ul>
                    </div>
                </section>
                <div class="sm:w-1/2 px-12">
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-bold">
                            <a title="{{ __('View Profile') }}"
                               href="{{ route('member.profile', ['member' => $member->id]) }}"
                               wire:navigate>{{ $member->first_name }}</a>
                        </h2>
                        @if ($member->profile->is_verified)
                            <!-- Verified Badge -->
                            <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" fill="#1D9BF0" stroke="#1D9BF0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M9 12.75L11.25 15 15 9.75" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        @endif

                        @if ($member->is_online)
                            <!-- Online Indicator -->
                            <div class="relative flex-shrink-0">
                                <div class="w-3 h-3 bg-green-400 rounded-full shadow-lg" style="box-shadow: 0 0 8px 2px rgba(74, 222, 128, 0.6);"></div>
                            </div>
                        @endif
                    </div>
                    <h3>{{ __('ui.age') }} {{ $member->profile->age }}, {{ $member->profile->city }}</h3>

                    <div class="my-4 space-y-2">
                            <flux:button icon="map-pin" title="{{ __('ui.distance') }}">{{ $distanceStr }}</flux:button>
                        @foreach($buttons as $button)
                            <flux:button icon="{{ $button->icon }}" title="{{ $button->question }}">{{ $button->answer }}</flux:button>
                        @endforeach
                    </div>

                    <div>
                        <flux:button icon="heart" variant="primary" color="green" wire:click="like"
                                     class="cursor-pointer">{{ __('ui.like') }}
                        </flux:button>
                        <flux:button icon="x-mark" variant="primary" color="red" wire:click="decline"
                                     class="cursor-pointer">{{ __('ui.decline') }}
                        </flux:button>
                    </div>
                </div>
            </div>
            @else
                <p>No more members to discover!</p>
            @endif
        </div>
    </div>
</div>
