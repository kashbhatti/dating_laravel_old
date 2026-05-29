<?php

namespace App\Models;

use App\Services\MemberService;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Like extends Pivot
{
    protected $table = 'likes';

    public $incrementing = false;

    protected $guarded = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'email_sent_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::created(function ($pivot) {
            MemberService::handleLikeAttached($pivot);
        });

        static::deleted(function ($pivot) {
            MemberService::handleLikeDetached($pivot);
        });

        static::updated(function ($pivot) {
            //
        });
    }
}
