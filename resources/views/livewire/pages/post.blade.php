<?php

use App\Enums\PostTypeEnum;
use App\Models\Comment;
use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use function Livewire\Volt\{state};

state(['post' => fn() => $this->post]);

new #[Layout('layouts.front')] class extends Component {
    public Post $post;
    public bool $allowComments = false;
    public string $author_name = '';
    public string $author_email = '';
    public string $comment = '';

    public function mount()
    {
        $this->allowComments = $this->post->allow_comments && $this->post->post_type === PostTypeEnum::POST;
    }

    public function getCommentsProperty()
    {
        return $this->post->comments()
            ->where('is_approved', true)
            ->latest()
            ->get();
    }

    public function saveComment()
    {
        $validated = $this->validate([
            'comment' => ['required', 'string', 'max:1000'],
            'author_email' => ['required', 'email', 'string', 'max:255'],
            'author_name' => ['required', 'string', 'max:255'],
        ]);

        //TODO: make a comments DTO and Create Comment Action to handle this logic
        Comment::create([
            'post_id' => $this->post->id,
            'author_name' => $validated['author_name'],
            'author_email' => $validated['author_email'],
            'comment' => $validated['comment'],
            'is_approved' => false,
        ]);

        // Reset form
        $this->reset(['author_name', 'author_email', 'comment']);

        session()->flash('comment_success', __('ui.comment_submitted') );
    }
}; ?>

<div class="w-full">
        <h2 class="font-semibold text-2xl text-gray-900 dark:text-gray-100 leading-tight mb-3">
            {{ $post->title }}
        </h2>
        <h3 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight my-3">
            {{ $post->sub_heading }}
        </h3>
        @php
            $sm = $post->getFirstMediaUrl('post_images', 'md');
        @endphp
        @if (!empty($sm))
            <a href="{{ route('post', ['post' => $post->id, 'permalink' => $post->permalink]) }}"><img
                    alt="{{ $post->title }}" src="{{ $sm }}" class="my-4 h-auto rounded-lg shadow-md"></a>
        @endif
        {!! Purifier::clean($post->body) !!}
        @if ($allowComments)
            {{-- Comments Section --}}
            <div class="mt-8 w-full sm:mx-auto">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">{{ __('ui.comments') }}</h3>

                {{-- Success Message --}}
                @if (session()->has('comment_success'))
                    <div
                        class="mb-6 bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg">
                        {{ session('comment_success') }}
                    </div>
                @endif

                {{-- Desktop Layout: Form on Left, Comments on Right --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {{-- Comment Form --}}
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 h-fit ring-1 ring-gray-300 dark:ring-gray-900">
                        <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">{{ __('ui.leave_comment') }}</h4>

                        <form wire:submit="saveComment">
                            {{-- Row 1: Name and Email (side by side on desktop, stacked on mobile) --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="author_name"
                                           class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        {{ __('ui.name') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="author_name"
                                        wire:model="author_name"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-cyan-500 dark:focus:ring-cyan-400 focus:border-transparent transition-colors"
                                        placeholder="{{ __('ui.your_name') }}"
                                    />
                                    @error('author_name')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="author_email"
                                           class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        {{ __('ui.email') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="email"
                                        id="author_email"
                                        wire:model="author_email"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-cyan-500 dark:focus:ring-cyan-400 focus:border-transparent transition-colors"
                                        placeholder="you@email.com"
                                    />
                                    @error('author_email')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('ui.no_email') }}</p>
                                </div>
                            </div>

                            {{-- Row 2: Comment Textarea --}}
                            <div class="mb-4">
                                <label for="comment"
                                       class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    {{ __('ui.comment') }} <span class="text-red-500">*</span>
                                </label>
                                <textarea
                                    id="comment"
                                    wire:model="comment"
                                    rows="6"
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-cyan-500 dark:focus:ring-cyan-400 focus:border-transparent transition-colors resize-none"
                                    placeholder="{{ __('ui.share_thoughts') }}"
                                ></textarea>
                                @error('comment')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('ui.max_1000') }}</p>
                            </div>

                            {{-- Submit Button --}}
                            <button
                                type="submit"
                                class="w-full bg-cyan-600 hover:cursor-pointer hover:bg-cyan-900 dark:bg-cyan-700 dark:hover:bg-cyan-600 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
                            >
                                {{ __('ui.submit_comment') }}
                            </button>
                        </form>
                    </div>

                    {{-- Comments List --}}
                    <div class="space-y-4">
                        @if (count($this->comments) > 0)
                            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 ring-1 ring-gray-300 dark:ring-gray-900">
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                                    {{ count($this->comments) }} {{ Str::plural('Comment', count($this->comments)) }}
                                </h4>

                                <div class="space-y-4">
                                    @foreach ($this->comments as $comment)
                                        <div
                                            class="border-b border-gray-200 dark:border-gray-700 last:border-0 pb-4 last:pb-0">
                                            {{-- Comment Header --}}
                                            <div class="flex items-start justify-between mb-2">
                                                <div class="flex items-center space-x-2">
                                                    {{-- Avatar --}}
                                                    <div
                                                        class="w-10 h-10 rounded-full bg-gradient-to-br from-cyan-400 to-blue-500 flex items-center justify-center text-white font-semibold">
                                                        {{ strtoupper(substr($comment->author_name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <p class="font-semibold text-gray-900 dark:text-gray-100">
                                                            {{ $comment->author_name }}
                                                        </p>
                                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                                            {{ $comment->created_at->diffForHumans() }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Comment Body --}}
                                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed ml-12">
                                                {{ $comment->comment }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-8 text-center ring-1 ring-gray-300 dark:ring-gray-900">
                                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500 mb-4" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <p class="text-gray-500 dark:text-gray-400 text-lg">{{ __('ui.no_comments') }}</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">{{ __('ui.first_comment') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
</div>
