<?php

use App\Models\Like;
use App\Models\Report;
use App\Models\ReportReason;
use Illuminate\Support\Facades\Auth;
use App\Models\ProfileCategory;
use App\Models\ProfileChoice;
use App\Models\ProfileQuestion;
use App\Models\User;
use App\Repositories\MemberRepository;
use App\Services\MemberService;
use Illuminate\Support\Facades\Cache;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.splide')] class extends Component {
    public User $member;
    public array $images = [];
    private MemberRepository $memberRepository;
    private ?bool $preference = null;
    private ?bool $sex = null;
    public int $age;
    public array $buttons = [];
    public array $icons = [];
    public int $distance;
    public string $distanceStr;
    public bool $isMiles = true;
    public float $lat;
    public float $lon;
    public int $userId;
    public bool $liked = false;
    public bool $mutualLiked = false;
    public $reportReasons;
    public int $reportReason = 1;
    public ?string $notes = null;

    public function boot(MemberRepository $memberRepository, MemberService $service)
    {
        $this->memberRepository = $memberRepository;
        $this->service = $service;
        $this->reportReasons = ReportReason::all();
    }

    public function mount()
    {
        session()->remove('current_profile');
        $this->userId = Auth::id();
        $this->getPreference();
        $this->fetchImages();
        $this->buttons = $this->service->fetchMainPills($this->member->id);
        $this->getMemberDistance();
        $this->getAboutMePillsProperty();

        if ($this->userId !== $this->member->id) {
            Auth::user()->views()->attach($this->member->id);
        }

        $this->checkLikes();
    }

    public function checkLikes()
    {
        //has logged in user liked this member?
        $this->liked = Auth::user()->hasLiked($this->member);
        //is mutual like?
        $this->mutualLiked = $this->liked && Auth::user()->isLikedBy($this->member);
    }

    /**
     * text answers
     * @return array
     */
    public function getMyAnswersProperty(): array
    {
        $myAnswersCollection = ProfileCategory::query()
            ->with([
                'profileQuestions' => function ($query) {
                    $query->select('id', 'profile_category_id', 'name', 'sort_order')
                        ->orderBy('sort_order', 'ASC');
                },
                'profileQuestions.profileAnswers' => function ($query) {
                    $query->where('user_id', $this->member->id);
                }
            ])
            ->whereSlug('my-answers')
            ->get();

        $myAnswers = [];

        foreach ($myAnswersCollection as $category) {
            foreach ($category->profileQuestions as $question) {
                if ($question->profileAnswers->isEmpty()) {
                    continue;
                }

                $answer = $question->profileAnswers->first();

                $myAnswers[] = [
                    'question' => $question->name,
                    'answer' => $answer->answer,
                ];
            }
        }

        return $myAnswers;
    }

    /**
     * about me text
     * @return string
     */
    public function getAboutMeProperty()
    {
        $aboutMe = ProfileCategory::query()
            ->with(['profileQuestions.profileAnswers' => function ($query) {
                $query->where('user_id', $this->member->id)
                    ->whereHasMorph('answerable', [ProfileQuestion::class]);
            }])
            ->where('slug', 'my-description')
            ->first();

        return $aboutMe->profileQuestions->first()->profileAnswers->first()->answer ?? '';
    }

    public function getAboutMePillsProperty(): array
    {
        $categories = ProfileCategory::query()
            ->with(['profileQuestions.profileChoices.profileAnswers' => function ($query) {
                $query->where('user_id', $this->member->id)
                    ->whereHasMorph('answerable', [ProfileChoice::class]);
            }])
            ->where('slug', 'about-me')
            ->get();

        $questions = [];
        $index = 0;

        $categoryName = $categories->first()->name ?? '';

        foreach ($categories as $category) {
            foreach ($category->profileQuestions as $question) {
                $questions[$index]['category'] = $categoryName;
                $questions[$index]['question'] = $question->name;

                $choices = $question->profileChoices;
                foreach ($choices as $choice) {
                    $answers = $choice->profileAnswers;

                    foreach ($answers as $answer) {
                        if ($answer->answerable_type === ProfileChoice::class) {
                            $choice = ProfileChoice::find($answer->answerable_id);
                            if ($choice) {
                                $questions[$index]['answers'][] = $choice->name;
                            }
                        }
                    }
                }
                $index++;
            }
        }

        return $questions;
    }

    public function getHobbiesProperty(): array
    {
        return $this->getPills('my-hobbies');
    }

    public function getHomeLifeProperty(): array
    {
        return $this->getPills('home-life');
    }

    public function getLookingForProperty(): array
    {
        $category = ProfileCategory::query()
            ->where('slug', 'i-am-looking-for')
            ->first();

        $minAge = $this->member->profile->min_age;
        $maxAge = $this->member->profile->max_age;

        return [
            'category' => $category->name ?? '',
            'min_age' => $minAge ?? null,
            'max_age' => $maxAge ?? null
        ];
    }

    public function getPills(string $slug): array
    {
        $categories = ProfileCategory::query()
            ->with(['profileQuestions.profileChoices.profileAnswers' => function ($query) {
                $query->where('user_id', $this->member->id)
                    ->whereHasMorph('answerable', [ProfileChoice::class]);
            }])
            ->where('slug', $slug)
            ->get();

        $questions = [];
        $index = 0;

        $categoryName = $categories->first()->name ?? '';

        foreach ($categories as $category) {
            foreach ($category->profileQuestions as $question) {
                $questions[$index]['category'] = $categoryName;
                $questions[$index]['question'] = $question->name;
                $questions[$index]['show_question'] = $question->show_question;

                $choices = $question->profileChoices;
                foreach ($choices as $choice) {
                    $answers = $choice->profileAnswers;

                    foreach ($answers as $answer) {
                        if ($answer->answerable_type === ProfileChoice::class) {
                            $choice = ProfileChoice::find($answer->answerable_id);
                            if ($choice) {
                                $questions[$index]['answers'][] = $choice->name;
                            }
                        }
                    }
                }
                $index++;
            }
        }
        return $questions;
    }

    private function getPreference(): void
    {
        $this->preference = Cache::remember('user.' . Auth::user()->id . '.sexual_preference', now()->addDay(), static fn() => Auth::user()->profile->sexual_preference);
        $this->sex = Cache::remember('user.' . Auth::user()->id . '.sex', now()->addDay(), static fn() => Auth::user()->profile->sex);
        $this->lat = Cache::remember('user.' . Auth::user()->id . '.lat', now()->addDay(), fn() => Auth::user()->profile->latitude);
        $this->lon = Cache::remember('user.' . Auth::user()->id . '.lon', now()->addDay(), fn() => Auth::user()->profile->longitude);
    }

    private function getMemberDistance(): void
    {
        //TODO repeated code, move to service or action
        $this->distance = Cache::remember('user.' . Auth::user()->id . '-' . $this->member->id . '.distance', now()->addDay(), fn() => $this->service->getMileage($this->lat, $this->lon, $this->member->profile->latitude, $this->member->profile->longitude, $this->isMiles));

        if ($this->distance < 5) {
            $this->distanceStr = $this->isMiles ? __('ui.less_than_miles') : __('ui.less_than_km');
        } else {
            $this->distanceStr = $this->isMiles ? str_replace(":number", $this->distance, __('ui.miles')) : str_replace(":number", $this->distance, __('ui.km'));
        }
    }

    private function fetchImages(): void
    {
        $this->images = [];

        if ($this->member->id === $this->userId) {
            $images = $this->member->images()->orderBy('sort_order')->get();
        } else {
            $images = $this->member->images()->where('is_approved', true)->orderBy('sort_order')->get();
        }

        foreach ($images as $image) {
            $this->images[] = [
                'sm' => $image->getFirstMediaUrl('profile_images', 'sm'),
                'md' => $image->getFirstMediaUrl('profile_images', 'md')
            ];
        }
    }

    public function like(): void
    {
        if ($this->member->id === Auth::id()) {
            return;
        }

        $this->sex = Cache::remember('user.' . Auth::user()->id . '.sex', now()->addDay(), static fn() => Auth::user()->profile->sex);
        if (!Auth::user()->hasLiked($this->member) && (
                is_null($this->member->profile->sexual_preference) ||
                $this->member->profile->sexual_preference === $this->sex // are they looking for me
            ) && (
                $this->preference === $this->member->profile->sex || is_null($this->preference) //their sex matches my preference
            )) {
            Auth::user()->likes()->attach($this->member->id);

            MemberService::handleLikeAttached(
                new Like(['user_id' => Auth::id(), 'member_id' => $this->member->id])
            );

            $this->checkLikes();
        }

        Flux::toast(
            text: __('notification.liked', ['name' => $this->member->first_name]),
            variant: 'success'
        );
    }

    public function unlike(): void
    {
        if ($this->member->id === Auth::id()) {
            return;
        }

        if (Auth::user()->hasLiked($this->member)) {
            Auth::user()->likes()->detach($this->member->id);

            MemberService::handleLikeDetached(
                new Like(['user_id' => Auth::id(), 'member_id' => $this->member->id])
            );

            $this->checkLikes();
        }

        Flux::toast(
            text: __('notification.unliked', ['name' => $this->member->first_name]),
            variant: 'danger'
        );
    }

    public function message()
    {
        if ($this->member->id === Auth::id()) {
            return;
        }
        $this->redirectIntended(default: route('messages', absolute: false), navigate: true);
    }

    public function backToProfile()
    {
        $this->redirectIntended(default: route('profile', absolute: false));
    }

    public function block()
    {
        if (!Auth::user()->hasBlocked($this->member)) {
            Auth::user()->blocks()->attach($this->member->id);
        }

        Flux::modal('report')->close();

        Flux::toast(
            text: __('notification.blocked', ['name' => $this->member->first_name]),
            variant: 'success'
        );
    }

    public function report()
    {
        $validated = $this->validate([
            'reportReason' => 'required|exists:report_reasons,id',
            'notes' => 'string|max:255|nullable',
        ]);

        $reported = Report::firstOrCreate([
            'user_id' => Auth::id(),
            'reported_user_id' => $this->member->id,
        ], [
            'report_reason_id' => $validated['reportReason'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $this->member->status = \App\Enums\UserStatusEnum::REPORTED;
        $this->member->save();

        Flux::modal('report')->close();

        Flux::toast(
            text: __('notification.reported', ['name' => $this->member->first_name]),
            variant: 'success'
        );
    }
}; ?>

<div x-data="{
        images: @entangle('images'),
        splide: null,
        init() {
            this.$nextTick(() => {
                this.splide = new Splide(this.$refs.splide, { perPage: 1, rewind: true });
                this.splide.mount();
            });
        },
    }">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('ui.member_profile') }}
        </h2>
    </x-slot>

    <div class="py-12 flex justify-center max-w-7xl sm:px-6 lg:px-8 w-full mx-auto">
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl w-full ring-1 ring-gray-300 dark:ring-gray-900">
            <div class="p-6 text-gray-900 dark:text-gray-100 flex flex-col sm:flex-row justify-center">
                <div class="w-full sm:w-1/2">
                    @if (count($images))
                        <section wire:ignore x-ref="splide" class="splide px-14" aria-label="Member Images"
                                 wire:key="splide-{{ data_get($member, 'id', 'none') }}">
                            <div class="splide__track">
                                <ul class="splide__list">
                                    @forelse ($images as $idx => $image)
                                        <li class="splide__slide flex flex-col items-center justify-center pb-8"
                                            wire:key="slide-{{ $member->id }}-{{ $idx }}">
                                            <img src="{{ $image['sm'] }}" alt="placeholder image"
                                                 class="sm:hidden rounded-2xl">
                                            <img src="{{ $image['md'] }}" alt="placeholder image"
                                                 class="hidden sm:block rounded-2xl">
                                        </li>
                                    @empty
                                    @endforelse
                                </ul>
                            </div>
                        </section>
                    @endif
                </div>
                <div class="sm:w-1/2 px-12">
                    <div class="flex justify-between items-start">
                        <div class="flex justify-between w-full">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h2 class="text-xl font-bold">{{ $member->first_name }}</h2>
                                    @if ($member->profile->is_verified)
                                        <!-- Verified Badge -->
                                        <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"
                                                fill="#1D9BF0" stroke="#1D9BF0" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M9 12.75L11.25 15 15 9.75" stroke="white" stroke-width="2"
                                                  stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    @endif

                                    @if ($member->is_online)
                                        <!-- Online Indicator -->
                                        <div class="relative flex-shrink-0">
                                            <div class="w-3 h-3 bg-green-400 rounded-full shadow-lg"
                                                 style="box-shadow: 0 0 8px 2px rgba(74, 222, 128, 0.6);"></div>
                                        </div>
                                    @endif
                                </div>
                                <h3>{{ __('ui.age') }} {{ $member->profile->age }}, {{ $member->profile->city }}</h3>
                            </div>
                            @if ($member->id === Auth::id())
                                <flux:button variant="primary" color="lime" class="hover:cursor-pointer"
                                             wire:click="backToProfile">{{ __('ui.back_profile') }}</flux:button>
                            @endif
                        </div>
                        @if ($member->id !== Auth::id())
                            <div>
                                <flux:dropdown position="bottom" align="end">
                                    <flux:button icon:trailing="ellipsis-vertical"></flux:button>
                                    <flux:navmenu>
                                        <flux:navmenu.item href="#" icon="user" wire:click="block">Block</flux:navmenu.item>
                                        <flux:navmenu.item href="#" icon="user-minus" variant="danger"
                                                           x-on:click="$flux.modal('report').show()"
                                        >Report
                                        </flux:navmenu.item>
                                    </flux:navmenu>
                                </flux:dropdown>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 space-y-2">
                        <flux:button icon="map-pin" class="mr-2"
                                     title="{{ __('ui.distance') }}">{{ $distanceStr }}</flux:button>
                        @foreach($buttons as $button)
                            <flux:button class="mr-2"
                                         icon="{{ $button->icon }}"
                                         title="{{ $button->question }}">{{ $button->answer }}</flux:button>
                        @endforeach
                    </div>

                    @if($userId !== $member->id)
                        <div class="mt-4">
                            @if(!$liked)
                                <flux:button icon="heart" variant="primary" color="pink" class="cursor-pointer"
                                             wire:click.prevent="like">{{ __('ui.like') }}
                                </flux:button>
                            @else
                                <flux:button icon="heart" variant="primary" color="pink" class="cursor-pointer"
                                             wire:click.prevent="unlike">{{ __('ui.unlike') }}
                                </flux:button>
                            @endif
                            @if($mutualLiked)
                                <flux:button icon="chat-bubble-left" variant="primary" color="green"
                                             class="ml-2 cursor-pointer"
                                             wire:click.prevent="message">{{ __('ui.message') }}
                                </flux:button>
                            @endif
                        </div>

                        <div class="mt-4">
                            <p>{{ __('ui.last_online') }} {{ $member->last_logged_in_at->diffForHumans() }}</p>
                        </div>
                    @endif

                    {{--                Profile Questions--}}
                    <div class="mt-4 space-y-4">
                        @foreach($this->myAnswers as $qa)
                            <div>
                                <p class="font-semibold text-rose-600 dark:text-rose-300 text-sm">"{{ $qa['question'] }}
                                    "</p>
                                <p class="font-bold">{{ $qa['answer'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    {{--                About Me--}}
                    @if($this->aboutMePills[0]['category'])
                        <div class="mt-4">
                            <h3 class="text-md font-bold">{{ $this->aboutMePills[0]['category'] }}</h3>
                            {{--                            Intro text--}}
                            <p>{{ $this->aboutMe }}</p>
                            {{--                About Me Pills--}}
                            @if(isset($this->aboutMePills[0]['category']) && isset($this->aboutMePills[0]['answers']))
                                <div class="mt-2">
                                    <p class="font-bold">{{ $this->aboutMePills[0]['category'] }}</p>
                                    <div class="flex flex-wrap mt-2">
                                        @foreach($this->aboutMePills as $qa)
                                            @foreach($qa['answers'] as $answer)
                                                <span
                                                    class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-sm font-medium mr-2 mb-2 px-3 py-1 rounded-full">{{ $answer }}</span>
                                            @endforeach
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($this->homeLife[0] && isset($this->homeLife[0]['answers']))
                        <div class="mt-4">
                            <p class="font-bold">{{ $this->homeLife[0]['category'] }}</p>
                            @foreach($this->homeLife as $qa)
                                @if (isset($qa['answers']))
                                    <p class="my-2 flex flex-wrap"> @if($qa['show_question'])
                                            {{ $qa['question'] }}
                                        @endif
                                        @foreach($qa['answers'] as $answer)
                                            <span
                                                class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-sm font-medium mx-1 mb-2 px-3 py-1 rounded-full">{{ $answer }}</span>
                                        @endforeach
                                    </p>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    @if($this->hobbies[0] && isset($this->hobbies[0]['answers']))
                        <div class="mt-4">
                            <p class="font-bold">{{ $this->hobbies[0]['category'] }}</p>
                            @foreach($this->hobbies as $qa)
                                @if (isset($qa['answers']))
                                    <p class="my-2 flex flex-wrap"> @if($qa['show_question'])
                                            {{ $qa['question'] }}
                                        @endif
                                        @foreach($qa['answers'] as $answer)
                                            <span
                                                class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-sm font-medium mx-1 mb-2 px-3 py-1 rounded-full">{{ $answer }}</span>
                                        @endforeach
                                    </p>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    @if($this->lookingFor)
                        <div class="mt-4">
                            <p class="font-bold mb-2">{{ $this->lookingFor['category'] }} <span
                                    class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-sm font-medium px-3 py-1 rounded-full">{{ __('ui.age') }}: {{ $this->lookingFor['min_age'] }} - {{ $this->lookingFor['max_age'] }}</span>
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <flux:modal name="report" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('ui.report_member') }}</flux:heading>
                @php
                    $string = str_replace(':name', $member->first_name, __('ui.report_choose_reason'));
                @endphp
                <flux:text class="my-2">{{ $string }}</flux:text>
                <flux:select id="reportReasonSelect" name="reportReasonSelect" placeholder="{{ __('ui.report_reason') }}"
                             wire:model="reportReason">
                    @foreach ($reportReasons as $reason)
                        <flux:select.option value="{{ $reason->id }}">{{ $reason->reason }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>

            <flux:textarea maxlength="255" placeholder="{{ __('ui.notes') }}" wire:model="notes" />

            <div class="flex">
                <flux:spacer/>
                <flux:button class="hover:cursor-pointer" x-on:click="$flux.modal('report').close()" variant="primary"
                             color="zinc">{{ __('ui.cancel') }}
                </flux:button>
                <flux:button class="ml-2 hover:cursor-pointer" wire:click="report" variant="primary" color="rose">
                    {{ __('ui.report') }}
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>
