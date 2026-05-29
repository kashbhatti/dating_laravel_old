<?php

use App\Models\Report;
use App\Models\ReportReason;
use App\Models\User;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {

    public User $user;
    public $reportReasons;
    public int $reportReason = 1;
    public ?string $notes = null;

    public function mount(): void
    {
        $this->user = Auth::user();
        $this->reportReasons = ReportReason::all();
    }

    public function getBlocksProperty()
    {
        return $this->user
            ->blocks()
            ->leftJoin('reports', function ($join) {
                $join->on('reports.reported_user_id', '=', 'users.id')
                    ->where('reports.user_id', '=', Auth::id());
            })
            ->select('users.*', 'reports.reported_user_id')
            ->orderBy('blocks.created_at', 'desc')
            ->get();
    }

    public function unBlock(int $memberId)
    {
        $user = User::findOrFail($memberId);

        if (Auth::user()->hasBlocked($user)) {
            Auth::user()->blocks()->detach($memberId);
        }

        Flux::toast(
            text: __('notification.un_blocked', ['name' => $user->first_name]),
            variant: 'success'
        );
    }

    public function report(int $memberId)
    {
        $user = User::findOrFail($memberId);
        $user->status = \App\Enums\UserStatusEnum::REPORTED;
        $user->save();

        $validated = $this->validate([
            'reportReason' => 'required|exists:report_reasons,id',
            'notes' => 'string|max:255|nullable',
        ]);

        $reported = Report::firstOrCreate([
            'user_id' => Auth::id(),
            'reported_user_id' => $user->id,
        ], [
            'report_reason_id' => $validated['reportReason'],
            'notes' => $validated['notes'] ?? null,
        ]);

        Flux::modal('report-' . $user->id)->close();

        Flux::toast(
            text: __('notification.reported', ['name' => $user->first_name]),
            variant: 'success'
        );
    }

}; ?>
<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('ui.blocks') }}
        </h2>
    </x-slot>

    <div class="py-12 flex justify-center w-full max-w-7xl sm:px-6 lg:px-8 mx-auto">
        <div
            class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl w-full ring-1 ring-gray-300 dark:ring-gray-900">
            <div class="p-6 text-gray-900 dark:text-gray-100 flex flex-col sm:flex-row justify-center">
                <div class="w-full">
                    <h2 class="text-2xl font-semibold mb-4">{{ __('ui.members_blocked') }}</h2>
                    <div class="space-y-8">
                        @forelse($this->blocks as $block)
                            @php
                                $sm = $block->images()->whereIsApproved(true)->orderBy('sort_order')->limit(1)->first()->getFirstMediaUrl('profile_images', 'sm') ?: asset('images/placeholder.png');
                            @endphp
                            <div class="p-4 dark:bg-gray-600 bg-gray-100 rounded-lg flex flex-col sm:flex-row gap-2 sm:gap-0 justify-between items-center">
                                <div class="flex flex-col sm:flex-row space-x-4 items-center text-center sm:text-left"><img src="{{ $sm }}"
                                                                              alt="{{ $block->first_name }}"
                                                                              class="w-16 h-16 rounded-full object-cover mr-4">
                                    @php
                                        $string = str_replace(':name', "<strong>" . $block->first_name . "</strong>", __('ui.blocked_when'));
                                        $string = str_replace(':date', $block->pivot->created_at->format('d M Y H:i'), $string);
                                    @endphp
                                    <p class="dark:text-sky-100">{!! $string !!}</p></div>
                                <div>
                                    @if (is_null($block->reported_user_id))
                                    <flux:button variant="primary" color="yellow" class="hover:cursor-pointer" icon="user"
                                                 x-on:click="$flux.modal('{{ 'report-'.$block->id }}').show()">{{ __('ui.report') }}</flux:button>
                                    @endif
                                    <flux:button variant="primary" color="sky" class="hover:cursor-pointer" icon="user"
                                                 wire:click="unBlock({{ $block->id }})">{{ __('ui.un_block') }}</flux:button>
                                </div>
                            </div>
                            <flux:modal :name="'report-'.$block->id" class="md:w-96">
                                <div class="space-y-6">
                                    <div>
                                        <flux:heading size="lg">{{ __('ui.report_member') }}</flux:heading>
                                        @php
                                            $string = str_replace(':name', $block->first_name, __('ui.report_choose_reason'));
                                        @endphp
                                        <flux:text class="my-2">{{ $string }}</flux:text>
                                        <flux:select id="reportReasonSelect" name="reportReasonSelect" placeholder="Report Reason"
                                                     wire:model="reportReason">
                                            @foreach ($reportReasons as $reason)
                                                <flux:select.option value="{{ $reason->id }}">{{ $reason->reason }}</flux:select.option>
                                            @endforeach
                                        </flux:select>
                                    </div>

                                    <flux:textarea maxlength="255" placeholder="Notes..." wire:model="notes"/>

                                    <div class="flex">
                                        <flux:spacer/>
                                        <flux:button class="hover:cursor-pointer" x-on:click="$flux.modal('{{ 'report-'.$block->id }}').close()" variant="primary"
                                                     color="zinc">{{ __('ui.cancel') }}
                                        </flux:button>
                                        <flux:button class="ml-2 hover:cursor-pointer" wire:click="report({{ $block->id }})" variant="primary" color="rose">
                                            {{ __('ui.report') }}
                                        </flux:button>
                                    </div>
                                </div>
                            </flux:modal>
                        @empty
                            <p class="text-gray-600">No blocks.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
