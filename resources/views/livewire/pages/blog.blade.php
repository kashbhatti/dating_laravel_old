<?php

use App\Enums\PostTypeEnum;
use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.front')] class extends Component {
    public ?Post $blog = null;

    public function mount()
    {
        $blog = Post::query()->where('post_type', PostTypeEnum::BLOG)->first();
        if (filled($blog)) {
            $this->blog = $blog;
        } else {
            abort(404);
        }
    }

    public function getPostsProperty()
    {
        return Post::query()->where('post_type', PostTypeEnum::POST)->orderBy('sort_order')->get();
    }
}; ?>

<div class="w-full">
    <h2 class="font-semibold text-2xl  text-gray-900 dark:text-gray-100 leading-tight mb-3">
        {{ $blog->title }}
    </h2>
    @if (!empty($blog->sub_heading))
        <h3 class="font-semibold text-xl  text-gray-900 dark:text-gray-100 leading-tight mb-3">
            {{ $blog->sub_heading }}
        </h3>
    @endif
    @php
        $md = $blog->getFirstMediaUrl('post_images', 'md');
    @endphp
    @if (!empty($md))
        <img alt="{{ $blog->title }}" src="{{ $md }}" class="my-4 h-auto rounded-lg shadow-md">
    @endif
    {!! Purifier::clean($blog->body) !!}
    @if (count($this->posts))
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 my-4">
            @forelse($this->posts as $post)
                <div class="flex flex-col items-center">
                    @php
                        $sm = $post->getFirstMediaUrl('post_images', 'sm');
                    @endphp
                    @if (isset($sm))
                        <a href="{{ route('post', ['post' => $post->id, 'permalink' => $post->permalink]) }}"><img
                                alt="{{ $post->title }}" src="{{ $sm }}"
                                class="my-4 h-auto rounded-lg shadow-md"></a>
                    @endif
                    <p class="my-2 text-lg hover:underline text-cyan-500 dark:text-cyan-400"><a
                            href="{{ route('post', ['post' => $post->id, 'permalink' => $post->permalink]) }}">{{ $post->title }}</a>
                    </p>
                </div>
            @empty
            @endforelse
        </div>
    @endif
</div>
