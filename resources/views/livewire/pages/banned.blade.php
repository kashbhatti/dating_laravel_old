<?php

use App\Enums\PostTypeEnum;
use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {
    public ?Post $banned = null;

    public function mount()
    {
        $banned = Post::query()->where('post_type', PostTypeEnum::BANNED)->first();
        if (filled($banned)) {
            $this->banned = $banned;
        } else {
            abort(404);
        }
    }
}; ?>
<div>
    <div class="py-12 flex justify-center w-full">
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl w-full md:w-2/3 sm:mx-12 md:mx-0 ring-1 ring-gray-300 dark:ring-gray-900">
            <div class="p-6 text-gray-900 dark:text-gray-100 flex flex-col sm:flex-row justify-center">
                <div class="w-full">
                    <h2 class="font-semibold text-2xl text-gray-900 dark:text-gray-100 leading-tight mb-3">
                        {{ $banned->title }}
                    </h2>
                    @if (!empty($banned->sub_heading))
                        <h3 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight mb-3">
                            {{ $banned->sub_heading }}
                        </h3>
                    @endif
                    @php
                        $md = $banned->getFirstMediaUrl('post_images', 'md');
                    @endphp
                    @if (!empty($md))
                        <img alt="{{ $banned->title }}" src="{{ $md }}" class="my-4 h-auto rounded-lg shadow-md">
                    @endif
                    {!! Purifier::clean($banned->body) !!}
                </div>
            </div>
        </div>
    </div>
</div>
