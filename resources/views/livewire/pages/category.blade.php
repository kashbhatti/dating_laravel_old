<?php

use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.front')] class extends Component {
    public Category $category;

    public function getPagesProperty()
    {
        return $this->category->pages()->orderBy('sort_order')->get();
    }

    public function getChildrenProperty()
    {
        return $this->category->children()->orderBy('sort_order')->get();
    }
}; ?>

<div class="w-full">
    <h2 class="font-semibold text-2xl  text-gray-900 dark:text-gray-100 leading-tight mb-3">
        {{ $category->name }}
    </h2>
    <h3 class="font-semibold text-xl  text-gray-900 dark:text-gray-100 leading-tight my-3">
        {{ $category->sub_heading }}
    </h3>
    @php
        $md = $category->getFirstMediaUrl('category_images', 'md');
    @endphp
    @if (!empty($md))
        <img alt="{{ $category->name }}" src="{{ $md }}" class="my-4 h-auto rounded-lg shadow-md">
    @endif
    @if (count($this->children))
        <h3 class="text-lg font-bold">{{ __('Sub categories') }}</h3>
        <ul class="list-disc ml-6 mt-2">
            @forelse($this->children as $child)
                <li><span class="my-2 hover:underline text-blue-500 dark:text-blue-500"><a
                            href="{{ route('category', ['category' => $child->id, 'slug' => $child->slug]) }}">{{ $child->name }}</a></span>
                </li>
            @empty
            @endforelse
        </ul>
    @endif
    @if (count($this->pages))
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 my-4">
            @forelse($this->pages as $page)
                <div class="flex flex-col items-center">
                    @php
                        $sm = $page->getFirstMediaUrl('post_images', 'sm');
                    @endphp
                    @if (!empty($sm))
                        <a href="{{ route('page', ['post' => $page->id, 'permalink' => $page->permalink]) }}"><img
                                alt="{{ $page->title }}" src="{{ $sm }}"
                                class="my-4 h-auto rounded-lg shadow-md"></a>
                    @endif
                    <p class="my-2 text-lg hover:underline text-cyan-500 dark:text-cyan-400"><a
                            href="{{ route('page', ['post' => $page->id, 'permalink' => $page->permalink]) }}">{{ $page->title }}</a>
                    </p>
                </div>
            @empty
            @endforelse
        </div>
    @endif
    {!! Purifier::clean($category->body) !!}
</div>
