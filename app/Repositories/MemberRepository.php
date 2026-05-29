<?php

/**
 * Class MemberRepository
 * Author: Kashif Bhatti
 * 30/08/2025
 */

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final class MemberRepository
{
    public function nextMemberDiscover(int $userId, int $minAge, int $maxAge, float $lat, float $lon, bool $sex, ?bool $sexual_preference = null, bool $isMiles = true)
    {
        $query = User::blocked()
            ->leftJoin('likes', function ($join) use ($userId) {
                $join->on('likes.member_id', '=', 'users.id')
                    ->where('likes.user_id', '=', $userId);
            })
            ->leftJoin('declines', function ($join) use ($userId) {
                $join->on('declines.member_id', '=', 'users.id')
                    ->where('declines.user_id', '=', $userId);
            })
            ->with(['profile', 'images' => function ($query) {
                $query->where('is_approved', 1);
            }])
            ->whereHasRole('customer')
            ->whereHas('profile', function ($q) use ($minAge, $maxAge) {
                $q->where(function ($query) {
                    $query->whereIsActive(true)
                        ->orWhere('is_dummy', true);
                })
                    ->where('age', '>=', $minAge)
                    ->where('age', '<=', $maxAge);
            })
            ->where('users.id', '!=', $userId)
            ->whereNull('likes.member_id')
            ->whereNull('declines.member_id')
            ->whereHas('images', function ($query) {
                $query->where('is_approved', 1);
            })
            ->whereHas('profile', function ($q) use ($sex) {
                $q->where(function ($query) use ($sex) {
                    $query->where('sexual_preference', $sex) // where they are looking for me or not
                    ->orWhereNull('sexual_preference');
                });
            })
            ->when(
                $sexual_preference !== null,
                fn ($q) => $q->whereHas('profile', function ($q) use ($sexual_preference) {
                    $q->whereSex($sexual_preference); //their sex matches my sexual preference
                })
            )
            ->addSelect([
                'is_online' => DB::raw(
                    "CASE WHEN users.last_logged_in_at >= (NOW() - INTERVAL 15 MINUTE) THEN 1 ELSE 0 END"
                ),
            ])
            ->near($lat, $lon, 500, $isMiles);

        return $query->first();
    }

    /**
     * @return Collection
     * Returns User collection who have unread messages older than 15 mins
     * To use in scheduled job for sending email notifications
     */
    public static function recipientSenderPairsWithUnreadMessages(): Collection
    {
        $mailSendScheduleMinutes = config('mail.unread_messages_time', 15);

        return User::query()
            ->join('profiles as rp', 'rp.user_id', '=', 'users.id')
            ->join('messages as m', 'm.recipient_user_id', '=', 'users.id')
            ->join('users as sender', 'sender.id', '=', 'm.sender_user_id')
            ->join('profiles as sp', 'sp.user_id', '=', 'sender.id')
            ->where('m.is_read', 0)
            ->whereNull('m.email_sent_at')
            ->where('m.created_at', '<=', now()->subMinutes($mailSendScheduleMinutes))
            ->where('rp.is_dummy', 0)
            ->where('sp.is_dummy', 0)
            ->where('users.newsletter_email', 1)
            ->select('users.id', 'users.locale', 'users.email', 'users.newsletter_email', 'sp.age', DB::raw('sender.id as sender_user_id'), 'users.first_name', 'users.last_name', DB::raw('sender.first_name as sender_first_name'), 'm.created_at')
            ->distinct(['users.id', 'sender.id'])
            ->orderByDesc('m.created_at')
            ->get();
    }

    /**
     * @return Collection
     * Returns User collection who have unread views older than 15 mins
     * To use in scheduled job for sending email notifications
     */
    public static function recipientSenderPairsWithUnreadViews(): Collection
    {
        $mailSendScheduleMinutes = config('mail.unread_messages_time', 15);

        return User::query()
            ->join('views', 'views.member_id', '=', 'users.id')
            ->join('users as viewer', 'viewer.id', '=', 'views.user_id')
            ->join('profiles as vp', 'vp.user_id', '=', 'viewer.id')
            ->join('profiles', 'profiles.user_id', '=', 'users.id')
            ->whereNull('views.read_at')
            ->whereNull('views.email_sent_at')
            ->where('users.newsletter_email', 1)
            ->where('views.created_at', '<=', now()->subMinutes($mailSendScheduleMinutes))
            ->where('vp.is_dummy', 0)
            ->where('profiles.is_dummy', 0)
            ->select([
                'users.id',
                'users.email',
                'users.locale',
                'users.first_name',
                'users.last_name',
                'viewer.id as sender_user_id',
                'viewer.first_name as sender_first_name',
                'views.created_at',
                'vp.age',
            ])
            ->orderByDesc('views.created_at')
            ->distinct(['users.id', 'viewer.id'])
            ->get();
    }

    /**
     * @return Collection
     * Returns User collection who have unread likes older than 15 mins
     * To use in scheduled job for sending email notifications
     */
    public static function recipientSenderPairsWithUnreadLikes(): Collection
    {
        $mailSendScheduleMinutes = config('mail.unread_messages_time', 15);

        return User::query()
            ->join('likes', 'likes.member_id', '=', 'users.id')
            ->join('users as viewer', 'viewer.id', '=', 'likes.user_id')
            ->join('profiles as vp', 'vp.user_id', '=', 'viewer.id')
            ->join('profiles', 'profiles.user_id', '=', 'users.id')
            ->whereNull('likes.read_at')
            ->whereNull('likes.email_sent_at')
            ->where('users.newsletter_email', 1)
            ->where('likes.created_at', '<=', now()->subMinutes($mailSendScheduleMinutes))
            ->where('vp.is_dummy', 0)
            ->where('profiles.is_dummy', 0)
            ->select([
                'users.id',
                'users.email',
                'users.locale',
                'users.first_name',
                'users.last_name',
                'viewer.id as sender_user_id',
                'viewer.first_name as sender_first_name',
                'likes.created_at',
                'vp.age',
            ])
            ->orderByDesc('likes.created_at')
            ->distinct(['users.id', 'viewer.id'])
            ->get();
    }
}
