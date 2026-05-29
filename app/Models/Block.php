<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Block extends Pivot
{
    protected $table = 'blocks';

    protected $guarded = [
        'created_at',
        'updated_at',
    ];
}
