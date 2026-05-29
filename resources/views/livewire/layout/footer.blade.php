<?php

use App\Enums\PostTypeEnum;
use App\Models\Post;
use Livewire\Volt\Component;

new class extends Component {
    public bool $showBlog = false;

    public function mount()
    {
        $this->showBlog = filled(Post::query()->where('post_type', PostTypeEnum::BLOG)->first());
    }

    public function getCategoriesProperty()
    {
        return Cache::remember('categories.footer', now()->addWeek(), fn() => \App\Models\Category::whereShowInFooter(true)->orderBy('sort_order')->get());
    }

    public function getPostsProperty()
    {
        return Cache::remember('posts.footer', now()->addWeek(), fn() => Post::whereShowInFooter(true)->where('post_type', PostTypeEnum::PAGE)->orderBy('sort_order')->get());
    }
}; ?>

<footer>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 sm:mb-6">
        <div
            class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg text-center text-sm text-gray-500 dark:text-gray-400 ring-1 ring-gray-300 dark:ring-gray-900">
            @if (count($this->categories) || count($this->posts))
                <div class="mb-4">
                    @if ($showBlog)
                        <a class="dark:hover:text-white hover:text-black mx-2"
                           href="{{ route('blog') }}">{{ __('ui.blog') }}</a>
                    @endif
                    @foreach($this->categories as $category)
                        @if ($showBlog || !$loop->first)
                            |
                        @endif
                        <a class="dark:hover:text-white hover:text-black mx-2"
                           href="{{ route('category', ['category' => $category->id, 'slug' => $category->slug]) }}">{{ $category->name }}</a>
                    @endforeach
                    @foreach($this->posts as $post)
                        @if ($showBlog || count($this->categories) > 0 || !$loop->first)
                            |
                        @endif
                        <a class="dark:hover:text-white hover:text-black mx-2"
                           href="{{ route('page', ['post' => $post->id, 'permalink' => $post->permalink]) }}">{{ $post->title }}</a>
                    @endforeach
                </div>
            @endif
            <p>&copy; {{ date('Y') }} <a class="dark:hover:text-white hover:text-black underline hover:no-underline underline-offset-2" href="https://dreamsites.co.uk"
                                         target="_blank">Dream Sites</a>. All rights reserved. <a
                    class="dark:hover:text-white hover:text-black underline hover:no-underline underline-offset-2" href="https://dreamsites.co.uk/product/dating-website-app/">Click here</a> if you are interested in
                purchasing this site.</p>
        </div>
    </div>
</footer>
