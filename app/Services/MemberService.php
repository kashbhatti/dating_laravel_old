<?php

/**
 * Class MemberService
 * Author: Kashif Bhatti
 * 06/09/2025
 */

namespace App\Services;

use App\Actions\Customer\ProfileCheckAction;
use App\Enums\MemberInfoEnum;
use App\Models\Chat;
use App\Models\Like;
use App\Models\Profile;
use App\Models\ProfileCategory;
use App\Models\ProfileQuestion;
use App\Models\User;
use App\Notifications\LikeReceived;
use App\Notifications\MessageReceived;
use App\Notifications\ViewReceived;
use App\Repositories\MemberRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MemberService
{
    public function fetchMainPills(int $memberId): array
    {
        $buttons = [];
        $categoryId = ProfileCategory::whereSlug('main-information')->value('id');

        $questions = ProfileQuestion::query()
            ->where('profile_category_id', $categoryId)
            ->with([
                // free-text answers attached directly to the question
                'profileAnswers' => fn ($q) =>
                $q->where('user_id', $memberId)->with('answerable'),

                // answers attached to the question's choices (multi-select)
                'profileChoices.profileAnswers' => fn ($q) =>
                $q->where('user_id', $memberId)->with('answerable'),

                'profileChoices:id,profile_question_id,name',
            ])
            ->orderBy('sort_order')
            ->get();

        foreach ($questions as $question) {
            // Collect answers from: (a) the question itself, and (b) its choices
            $answers = collect();

            // (a) Free-text answers on the question
            if ($question->relationLoaded('profileAnswers')) {
                $answers = $answers->merge($question->profileAnswers);
            }

            // (b) Choice answers via each choice
            if ($question->relationLoaded('profileChoices')) {
                $answers = $answers->merge(
                    $question->profileChoices->flatMap(fn ($choice) => $choice->profileAnswers)
                );
            }

            if ($answers->isEmpty()) {
                continue;
            }

            // one “button” per selected answer (multi-select = multiple buttons):
            foreach ($answers as $ans) {
                $val = $ans->resolved_answer;
                if ($val === null) {
                    continue;
                }

                //cm to feet and inches for height
                if ($question->slug === 'height' && is_numeric($val)) {
                    $cm = (int)$val;
                    $inchesTotal = round($cm / 2.54);
                    $feet = intdiv($inchesTotal, 12);
                    $inches = $inchesTotal % 12;
                    $val = "{$feet}' {$inches}\" - {$cm}cm";
                }

                $buttons[] = (object) [
                    'question' => $question->name,
                    'answer'   => $val,
                    'icon'     => MemberInfoEnum::iconForSlug($question->slug),
                ];
            }

            // one button per question, joining multiple choices:
            /*
            $joined = $answers->map->resolved_answer->filter()->unique()->values()->join(', ');
            if ($joined !== '') {
                $this->buttons[] = (object) [
                    'question' => $question->name,
                    'answer'   => $joined,
                    'icon'     => null,
                ];
            }
            */
        }
        return $buttons ?? [];
    }

    /**
     * Great-circle distance between two lat/lon points.
     *
     * @throws \InvalidArgumentException
     */
    public function getMileage(
        float $fromLat,
        float $fromLog,
        float $toLat,
        float $toLon,
        bool $miles = true
    ): int {
        // Basic validation
        foreach ([['lat',$fromLat], ['lat',$toLat]] as [$k, $v]) {
            if ($v < -90 || $v > 90) {
                throw new \InvalidArgumentException("{$k} must be between -90 and 90.");
            }
        }
        foreach ([['lon',$fromLog], ['lon',$toLon]] as [$k, $v]) {
            if ($v < -180 || $v > 180) {
                throw new \InvalidArgumentException("{$k} must be between -180 and 180.");
            }
        }

        // Same point fast-path
        if ($fromLat === $toLat && $fromLog === $toLon) {
            return 0;
        }

        // Convert to radians
        $φ1 = deg2rad($fromLat);
        $φ2 = deg2rad($toLat);
        $Δφ = deg2rad($toLat - $fromLat);
        $Δλ = deg2rad($toLon - $fromLog);

        // Haversine
        $sinΔφ2 = sin($Δφ / 2.0);
        $sinΔλ2 = sin($Δλ / 2.0);

        $a = $sinΔφ2 * $sinΔφ2
            + cos($φ1) * cos($φ2) * $sinΔλ2 * $sinΔλ2;

        // Clamp for numerical safety
        $a = min(1.0, max(0.0, $a));

        $c = 2.0 * atan2(sqrt($a), sqrt(1.0 - $a));

        // Earth mean radius
        $R = $miles ? 3958.7613 /* miles */ : 6371.0088 /* km */;

        // Return whole miles/km as per signature
        return (int)round($R * $c);
    }

    public static function handleLikeAttached(Like $pivot): void
    {
        $userA = $pivot->user_id;
        $userB = $pivot->member_id;

        // Check if the other user already liked this user
        $mutual = \DB::table('likes')
            ->where('user_id', $userB)
            ->where('member_id', $userA)
            ->exists();

        if ($mutual) {
            $chat = Chat::where([
                'sender_user_id' => $userA,
                'recipient_user_id' => $userB,
            ])->orWhere([
                'recipient_user_id' => $userA,
                'sender_user_id' => $userB,
            ])->first();

            if (!filled($chat)) {
                // Create new chat
                $chat = new Chat();
                $chat->sender_user_id = $userA;
                $chat->recipient_user_id = $userB;
            }

            $chat->read_only = false;
            $chat->save();
        }
    }

    public static function handleLikeDetached(Like $pivot): void
    {
        $userA = $pivot->user_id;
        $userB = $pivot->member_id;
        // Find chat and set read_only = true so the members can't message each other
        Chat::where(function ($q) use ($userA, $userB) {
            $q->where('sender_user_id', $userA)->where('recipient_user_id', $userB);
        })->orWhere(function ($q) use ($userA, $userB) {
            $q->where('sender_user_id', $userB)->where('recipient_user_id', $userA);
        })->update(['read_only' => true]);
    }

    /**
     * @return void
     * Sends notifications to users with unread messages
     */
    public static function sendUnreadMessageNotifications(): void
    {
        $recipients = MemberRepository::recipientSenderPairsWithUnreadMessages();

        foreach ($recipients as $user) {
            try {
                $user->notify(new MessageReceived($user, $user->sender_first_name, $user->age, $user->sender_user_id));

                \App\Models\Message::where('recipient_user_id', $user->id)
                    ->where('sender_user_id', $user->sender_user_id)
                    ->whereNull('email_sent_at')
                    ->where('is_read', 0)
                    ->update(['email_sent_at' => now()]);
            } catch (\Exception $e) {
                Log::error("Failed to log sending message notification for user ID: {$user->id}. Error: " . $e->getMessage());
            }
        }
    }

    /**
     * @return void
     * Sends notifications to users with unread views
     */
    public static function sendUnreadViewsNotifications(): void
    {
        $recipients = MemberRepository::recipientSenderPairsWithUnreadViews();
        foreach ($recipients as $user) {
            try {
                $user->notify(new ViewReceived($user, $user->sender_first_name, $user->age, $user->sender_user_id));

                DB::table('views')
                    ->where('member_id', $user->id)
                    ->where('user_id', $user->sender_user_id)
                    ->whereNull('email_sent_at')
                    ->whereNull('read_at')
                    ->update(['email_sent_at' => now()]);

            } catch (\Exception $e) {
                Log::error("Failed to log sending view notification for user ID: {$user->id}. Error: " . $e->getMessage());
            }
        }
    }

    /**
     * @return void
     * Sends notifications to users with unread likes
     */
    public static function sendUnreadLikesNotifications(): void
    {
        $recipients = MemberRepository::recipientSenderPairsWithUnreadLikes();

        foreach ($recipients as $user) {
            try {
                $user->notify(new LikeReceived($user, $user->sender_first_name, $user->age, $user->sender_user_id));

                DB::table('likes')
                    ->where('member_id', $user->id)
                    ->where('user_id', $user->sender_user_id)
                    ->whereNull('email_sent_at')
                    ->whereNull('read_at')
                    ->update(['email_sent_at' => now()]);

            } catch (\Exception $e) {
                Log::error("Failed to log sending like notification for user ID: {$user->id}. Error: " . $e->getMessage());
            }
        }
    }

    public static function updateProfileScore()
    {
        $users = User::query()
            ->whereHas('profile', fn ($q) => $q->where('is_dummy', false))
            ->with(['profile' => fn ($q) => $q->where('is_dummy', false)])
            ->get();

        /** @var User $user */
        foreach ($users as $user) {
            try {
                $loggedInAt = $user->last_logged_in_at ?? $user->created_at;

                $hoursSinceLastLogin = now()->diffInHours($loggedInAt);

                if ($hoursSinceLastLogin <= 2) {
                    $profileScore = 140;
                } elseif ($hoursSinceLastLogin <= 4) {
                    $profileScore = 120;
                } elseif ($hoursSinceLastLogin <= 8) {
                    $profileScore = 100;
                } elseif ($hoursSinceLastLogin <= 12) {
                    $profileScore = 80;
                } elseif ($hoursSinceLastLogin <= 16) {
                    $profileScore = 60;
                } elseif ($hoursSinceLastLogin <= 20) {
                    $profileScore = 50;
                } elseif ($hoursSinceLastLogin <= 24) {
                    $profileScore = 40;
                } elseif ($hoursSinceLastLogin <= 48) {
                    $profileScore = 30;
                } elseif ($hoursSinceLastLogin <= 72) {
                    $profileScore = 20;
                } elseif ($hoursSinceLastLogin <= 144) {
                    $profileScore = 10;
                } else {
                    $profileScore = 0;
                }

                $userCheck = new ProfileCheckAction($user);

                if ($userCheck->handle()) {
                    //is profile complete
                    $profileScore += 40;
                }

                if ($user->profile->is_subscribed) {
                    $profileScore += 30;
                }

                if ($user->profile->is_verified) {
                    $profileScore += 30;
                }

                $user->profile->profile_score = $profileScore;
                $user->profile->save();

            } catch (\Exception $e) {
                Log::error("Failed to update profile score for user ID {$user->id}: " . $e->getMessage());
            }
        }

        //set 50% of dummy profiles to be logged in randomly to show 'online' indicator
        $users = User::query()->whereHas('profile', function ($q) {
            $q->where('is_dummy', true);
        })->get();

        foreach ($users as $dummyUser) {
            if (random_int(0, 1) === 1) {
                $dummyUser->last_logged_in_at = now();
                $dummyUser->save();
            }
        }
    }

    /**
     * @return void
     * Updates age field in profiles table based on dob field
     */
    public static function updateAge(): void
    {
        $profiles = Profile::where('is_dummy', 0)->select('id', 'dob')->get();
        foreach ($profiles as $profile) {
            $now = new \DateTime();
            $age = Carbon::parse($profile->dob)->diff($now);
            if ($age->y === $profile->age) {
                continue;
            }
            $profile->age = $age->y;
            $profile->save();
        }
    }
}
