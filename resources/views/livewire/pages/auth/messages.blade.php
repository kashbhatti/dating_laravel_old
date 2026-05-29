<?php

use App\Events\MessageCreatedEvent;
use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

new #[Layout('layouts.messages')] class extends Component {

    public ?Chat $selectedChat = null;
    public User $user;
    public ?User $selectedRecipient = null;
    public string $message = '';

    public function mount()
    {
        $this->user = Auth::user();
    }

    public function with(): array
    {
        //TODO move this into Service class to allow API reuse
        $latestMessages = DB::table('messages')
            ->select(
                'id',
                'chat_id',
                'message',
                'created_at',
                DB::raw('ROW_NUMBER() OVER (PARTITION BY chat_id ORDER BY created_at DESC) AS rn')
            );

        // Subquery: unread counts per chat for the current user
        $unreadCounts = DB::table('messages')
            ->select('chat_id', DB::raw('COUNT(*) AS unread_count'))
            ->where('recipient_user_id', auth()->id())
            ->where('is_read', false)
            ->groupBy('chat_id');

        $contacts = User::blocked()
            ->join('chats', function (JoinClause $join) {
                $join
                    ->on(function (JoinClause $j) {
                        $j->on('chats.sender_user_id', '=', 'users.id')
                            ->where('chats.recipient_user_id', '=', $this->user->id);
                    })
                    ->orOn(function (JoinClause $j) {
                        $j->on('chats.recipient_user_id', '=', 'users.id')
                            ->where('chats.sender_user_id', '=', $this->user->id);
                    });
            })
            ->leftJoinSub($latestMessages, 'lm', function ($join) {
                $join->on('lm.chat_id', '=', 'chats.id')
                    ->where('lm.rn', '=', 1);
            })
            ->leftJoinSub($unreadCounts, 'uc', function ($join) {
                $join->on('uc.chat_id', '=', 'chats.id');
            })
            ->selectRaw(
                'users.id, users.first_name, chats.id AS chat_id, ' .
                'lm.message, lm.created_at AS message_created_at, ' .
                'COALESCE(lm.created_at, chats.created_at) AS last_activity, ' .
                'COALESCE(uc.unread_count, 0) AS unread_count'
            )
            ->orderByDesc('last_activity')
            ->get();

        if (!isset($this->selectedChat)) {
            $this->chat = isset($contacts[0]) && $contacts[0]->chat_id ? Chat::find($contacts[0]->chat_id) : null;

            if (!isset($this->chat)) {
                $this->chat = Chat::where('sender_user_id', auth()->id())
                    ->orWhere('recipient_user_id', auth()->id())
                    ->orderBy('created_at', 'desc')
                    ->first();
            }
            $this->selectedChat = $this->chat;
        } else {
            $this->chat = $this->selectedChat;
        }

        if (isset($this->chat)) {
            //mark this chats messages as read
            $messages = $this->chat->messages()
                ->where('recipient_user_id', auth()->id())
                ->where('is_read', false)
                ->get();

            foreach ($messages as $message) {
                $message->is_read = true;
                $message->save();
            }

            $recipient = $this->selectedRecipient;

            if (!isset($recipient)) {
                if ($this->chat->sender_user_id === auth()->id()) {
                    $recipient = User::find($this->chat->recipient_user_id);
                } else {
                    $recipient = User::find($this->chat->sender_user_id);
                }
                $this->selectedRecipient = $recipient;
            }
        }

        return [
            'contacts' => $contacts,
            'messages' => isset($this->chat) ? $this->chat->messages()->orderBy('created_at')->get() : null,
            'recipient' => $recipient ?? null,
        ];
    }

    public function selectRecipient(int $userId): void
    {
        $this->selectedRecipient = User::find($userId);
        //update chat
        $this->selectedChat = Chat::query()
            ->where(function ($q) use ($userId) {
                $q->where('sender_user_id', auth()->id());
                $q->where('recipient_user_id', $userId);
            })
            ->orWhere(function ($q) use ($userId) {
                $q->where('sender_user_id', $userId);
                $q->where('recipient_user_id', auth()->id());
            })
            ->first();
        $this->dispatch('scroll-to-bottom');
    }

    public function storeMessage(): void
    {
        if (!$this->selectedChat->read_only) {
            $validated = $this->validate([
                'message' => ['required', 'string', 'max:2000', 'regex:/\S/'],
            ]);

            $raw = $validated['message'];

            $safe = strip_tags($raw);
            $safe = preg_replace("/\r\n?|\x{2028}|\x{2029}/u", "\n", $safe);
            $safe = trim($safe);

            //TODO create DTO and Service class to allow API reuse
            $data = [
                'sender_user_id' => auth()->id(), //i sent the message
                'recipient_user_id' => $this->selectedRecipient->id, //receiving the message
                'message' => $safe,
            ];

            $message = $this->selectedChat->messages()->create($data);

            broadcast(new MessageCreatedEvent($message));
        }
        $this->message = '';
        $this->dispatch('scroll-to-bottom');
    }

    /**
     * @param array $data
     * @return void
     * Message Received listener for Echo private channel.
     * Listens to messages sent to the authenticated user and refreshes
     * the component if the message is for the currently selected chat.
     */
    #[On('echo-private:App.Models.User.{user.id},.message.created')]
    public function messageReceived(array $data): void
    {
        if (($data['recipient_user_id'] ?? null) === Auth::id()) {
            $this->dispatch('$refresh');
        }
    }
}; ?>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        {{ __('ui.messages') }}
    </h2>
</x-slot>
<div class="flex justify-center w-full h-full overflow-hidden py-0 md:py-6">
    <div
        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm md:rounded-2xl w-full h-full mx-auto max-w-7xl lg:px-8 flex flex-col ring-1 ring-gray-300 dark:ring-gray-900">
        <div class="text-gray-900 dark:text-gray-100 flex flex-col min-h-0 flex-1 overflow-hidden">
            <div class="flex flex-col overflow-hidden h-full flex-1 min-h-0" x-data="{ mobileShowChat: false }">
                <div class="flex-1 flex overflow-hidden min-h-0 relative">
                    <!-- Left Column - Contacts List (1/4) -->
                    <div
                        class="w-full md:w-1/4 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 flex flex-col absolute inset-0 md:relative md:inset-auto transition-transform duration-300 ease-in-out z-10"
                        :class="mobileShowChat ? '-translate-x-full md:translate-x-0' : 'translate-x-0'"
                    >
                        <!-- Contacts List -->
                        <div
                            class="flex-1 overflow-y-auto border-gray-100 dark:border-gray-700 border-t sm:border-none">
                            @forelse($contacts as $contact)
                                <a href="#"
                                   @if ($contact->id === $recipient->id) aria-current="true" @endif
                                   @click.prevent="
                                            $wire.selectRecipient({{ $contact->id }}).then(() => {
                                                mobileShowChat = true;
                                                $nextTick(() => {
                                                    window.dispatchEvent(new CustomEvent('scroll-to-bottom'));
                                                });
                                            });
                                        "
                                >
                                    <div
                                        @class([
                                        'flex items-center gap-3 p-4 hover:bg-gray-200 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700',
                                        'bg-gray-200 dark:bg-gray-700' => $contact->id === $recipient->id,
                                        ])
                                    >
                                        @php
                                            $sm = null;
                                            if (filled($contact->primaryImage()->first())) {
                                                $sm = $contact->primaryImage()->first()->getFirstMediaUrl('profile_images', 'sm') ?: "https://ui-avatars.com/api/?name=$contact->first_name+$contact->last_name";
                                            }
                                                $unread = $contact->unread_count ?? 0;
                                        @endphp
                                        <div class="relative inline-block">
                                            @if ($sm)
                                                <img src="{{ $sm }}"
                                                 alt="{{ $contact->first_name }}"
                                                 class="w-12 h-12 rounded-full object-cover flex-shrink-0">
                                            @endif
                                            @if($unread > 0 && $contact->id !== $recipient->id)
                                                <span
                                                    role="status"
                                                    aria-label="{{ $unread }} unread messages"
                                                    class="absolute -top-1 -right-1 inline-flex items-center justify-center bg-red-600 text-white text-[10px] font-semibold leading-none rounded-full w-5 h-5 ring-2 ring-white dark:ring-gray-800"
                                                >
                                                        {{ $unread > 99 ? '99+' : $unread }}
                                                    </span>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex justify-between items-baseline">
                                                <h3 class="font-semibold text-gray-900 dark:text-gray-100 truncate">{{ $contact->first_name }}</h3>
                                                <span
                                                    wire:key="contact-{{ $contact->chat_id }}-{{ $contact->message_created_at ? \Illuminate\Support\Carbon::parse($contact->message_created_at)->timestamp : 'null' }}"
                                                    class="hidden xl:block text-xs text-gray-500 dark:text-gray-400"
                                                    x-data="{
    ts: @js($contact->message_created_at ? \Illuminate\Support\Carbon::parse($contact->message_created_at)->toIso8601String() : null),
    display: '',
    format() {
      if (!this.ts) { this.display = ''; return }
      const then = new Date(this.ts)
      const seconds = Math.floor((Date.now() - then.getTime()) / 1000)
      const s = Math.max(0, seconds)
      const rtf = new Intl.RelativeTimeFormat(navigator.language || 'en', { numeric: 'auto' })
      const divisions = [
        { amount: 60, name: 'second' },
        { amount: 60, name: 'minute' },
        { amount: 24, name: 'hour' },
        { amount: 7, name: 'day' },
        { amount: 4.34524, name: 'week' },
        { amount: 12, name: 'month' },
        { amount: Number.POSITIVE_INFINITY, name: 'year' },
      ]
      let duration = s
      for (let i = 0; i < divisions.length; i++) {
        if (Math.abs(duration) < divisions[i].amount) {
          this.display = rtf.format(-Math.round(duration), divisions[i].name)
          return
        }
        duration = duration / divisions[i].amount
      }
    }
  }"
                                                    x-init="
    format();
    const id = setInterval(() => format(), 60_000);
    if (typeof cleanup === 'function') cleanup(() => clearInterval(id));
  "
                                                    x-text="display">
                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 truncate">{{ isset($contact->message) ? strlen(Crypt::decryptString($contact->message)) > 30 ? Str::take(Crypt::decryptString($contact->message), 30) . "..." : Crypt::decryptString($contact->message) : '' }}</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <p class="p-4 text-gray-500 dark:text-gray-400">{{ __('ui.mutual_likes_not_found') }}</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Main Column - Chat Area (3/4) -->
                    <div
                        class="flex flex-col min-h-0 bg-gray-50 dark:bg-gray-900 absolute inset-0 md:relative md:inset-auto md:w-3/4 transition-transform duration-300 ease-in-out z-20"
                        :class="mobileShowChat ? 'translate-x-0' : 'translate-x-full md:translate-x-0'"
                    >
                        <!-- Chat Header -->
                        <div
                            class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 border-t md:border-t-0 p-4">
                            <div class="flex items-center gap-3">
                                @php
                                    $sm = '';
                                    if (isset($recipient)) {
                                        $sm = null;
                                        if (filled($contact->primaryImage()->first())) {
                                            $sm = $recipient->primaryImage()->first()->getFirstMediaUrl('profile_images', 'sm') ?: "https://ui-avatars.com/api/?name=$recipient->first_name+$recipient->last_name";
                                        }
                                    }
                                @endphp
                                    <!-- Back button for mobile -->
                                <button
                                    @click="mobileShowChat = false"
                                    class="md:hidden p-1 -ml-1 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 cursor-pointer"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M15 19l-7-7 7-7"/>
                                    </svg>
                                </button>
                                @if (isset($recipient))
                                @if ($sm)
                                    <img src="{{ $sm }}"
                                     alt="{{ $recipient->first_name }}"
                                     class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                                @endif
                                <div>
                                    <h2 class="font-semibold text-gray-900 dark:text-gray-100">{{ $recipient->first_name }}</h2>
                                    <p
                                        class="text-xs text-gray-500 dark:text-gray-400"
                                        wire:key="recipient-last-seen-{{ $recipient?->last_logged_in_at ? \Illuminate\Support\Carbon::parse($recipient->last_logged_in_at)->timestamp : 'null' }}"
                                        x-data="{
    // Translation template with placeholder we will replace client-side
    tpl: @js(__('ui.last_seen', ['time' => ':time'])),
    ts: @js($recipient?->last_logged_in_at ? \Illuminate\Support\Carbon::parse($recipient->last_logged_in_at)->toIso8601String() : null),
    display: '',
    format() {
      if (!this.ts) { this.display = ''; return }
      const then = new Date(this.ts)
      const seconds = Math.floor((Date.now() - then.getTime()) / 1000)
      const s = Math.max(0, seconds)
      const rtf = new Intl.RelativeTimeFormat(navigator.language || 'en', { numeric: 'auto' })
      const divisions = [
        { amount: 60, name: 'second' },
        { amount: 60, name: 'minute' },
        { amount: 24, name: 'hour' },
        { amount: 7, name: 'day' },
        { amount: 4.34524, name: 'week' },
        { amount: 12, name: 'month' },
        { amount: Number.POSITIVE_INFINITY, name: 'year' },
      ]
      let duration = s
      for (let i = 0; i < divisions.length; i++) {
        if (Math.abs(duration) < divisions[i].amount) {
          this.display = rtf.format(-Math.round(duration), divisions[i].name)
          return
        }
        duration = duration / divisions[i].amount
      }
    }
  }"
                                        x-init="
    format();
    const id = setInterval(() => format(), 60_000);
    if (typeof cleanup === 'function') cleanup(() => clearInterval(id));
  "
                                        x-text="tpl.replace(':time', display)"
                                    ></p>
                                </div>
                                    @endif
                            </div>
                        </div>

                        <!-- Messages Area -->
                        <div
                            class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-150 dark:bg-gray-900"
                            x-data="{ scrollToBottom(){ this.$el.scrollTop = this.$el.scrollHeight } }"
                            x-init="$nextTick(() => requestAnimationFrame(() => scrollToBottom()))"
                            x-on:scroll-to-bottom.window="requestAnimationFrame(() => scrollToBottom())"
                        >
                            @if (isset($messages))
                            @forelse($messages as $message)
                                @php
                                    $sentAt = Carbon::parse($message->created_at)->format("j/n/Y G:i");
                                @endphp
                                @if ($message->sender_user_id === auth()->id())
                                    <!-- Sent Message -->
                                    <div class="flex gap-2 items-start justify-end">
                                        <div class="max-w-xs md:max-w-md lg:max-w-lg">
                                            <div class="bg-lime-500 dark:bg-lime-600 rounded-lg p-3 shadow-sm">
                                                <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $message->message }}</p>
                                            </div>
                                            <span
                                                class="text-xs text-gray-500 dark:text-gray-400 mt-1 block text-right">{{ __('ui.sent_at', ['date_time' => $sentAt]) }}</span>
                                        </div>
                                    </div>
                                @else
                                    <!-- Received Message -->
                                    <div class="flex gap-2 items-start">
                                        <div class="max-w-xs md:max-w-md lg:max-w-lg">
                                            <div class="bg-white dark:bg-gray-700 rounded-lg p-3 shadow-sm">
                                                <p class="text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $message->message }}</p>
                                            </div>
                                            <span
                                                class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">{{ __('ui.received_at', ['date_time' => $sentAt]) }}</span>
                                        </div>
                                    </div>
                                @endif
                            @empty
                                <p class="p-4 text-gray-500 dark:text-gray-400">{{ __('ui.no_messages') }}</p>
                            @endforelse
                            @else
                                <p class="p-4 text-gray-500 dark:text-gray-400">{{ __('ui.no_messages') }}</p>
                            @endif
                        </div>

                        <!-- Message Input -->
                        <div
                            class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 py-4 pl-4 pr-4 lg:pr-0">
                            <form
                                x-data="{
      maxRows: 5,
      lh: 0,
      init() {
        const cs = getComputedStyle(this.$refs.ta);
        this.lh = parseFloat(cs.lineHeight) || 20;
        this.$refs.ta.style.maxHeight = (this.lh * this.maxRows) + 'px';
        this.$refs.ta.style.overflowY = 'hidden';
        this.grow();
      },
      grow() {
        const el = this.$refs.ta;
        el.style.height = 'auto';
        const cap = this.lh * this.maxRows;
        const newH = Math.min(el.scrollHeight, cap);
        el.style.height = newH + 'px';
        // Toggle scroll when exceeding 5 rows
        el.style.overflowY = el.scrollHeight > cap ? 'auto' : 'hidden';
      },
      reset() {
        const el = this.$refs.ta;
        el.value = '';
        // Return to single-row look
        el.style.height = null;
        el.style.overflowY = 'hidden';
      }
    }"
                                x-ref="form"
                                wire:submit="storeMessage"
                                class="flex gap-4"
                            >
    <textarea
        x-ref="ta"
        rows="1"
        placeholder="{{ __('ui.type_a_message') }}"
        wire:model.defer="message"
        required
        class="flex-1 p-4 resize-none rounded-lg border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 dark:text-gray-100 focus:border-lime-500 dark:focus:border-lime-500 focus:ring-lime-500 dark:focus:ring-lime-500"
        style="overflow-y: hidden;"
        @input="grow()"
        @keydown.enter="
        if (!$event.shiftKey) {
          $event.preventDefault();
          const msg = $el.value?.trim();
          if (msg && msg.length) {
            $wire.storeMessage().then(() => {
              $nextTick(() => { reset(); });
            });
          }
        }
      "
        @keydown.shift.enter=""
    ></textarea>
                                @if (isset($selectedChat))
                                    @if (!$selectedChat->read_only)
                                        <button
                                            type="submit"
                                            class="px-4 py-2 bg-lime-500 hover:bg-lime-600 text-white rounded-lg font-medium hover:cursor-pointer"
                                        >
                                            {{ __('ui.send') }}
                                        </button>
                                    @endif
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.hook('morph.updated', () => {
            window.dispatchEvent(new CustomEvent('scroll-to-bottom'))
        })
    })
</script>
