<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class View extends Pivot
{
    protected $table = 'views';

    public $incrementing = false;

    protected $guarded = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'email_sent_at' => 'datetime',
    ];
}
