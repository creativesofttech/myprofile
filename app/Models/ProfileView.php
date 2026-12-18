<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'visitor_hash',
    'page',
    'duration_seconds',
    'viewed_at',
])]
class ProfileView extends Model
{
    protected function casts(): array
    {
        return [
            'duration_seconds' => 'integer',
            'viewed_at' => 'datetime',
        ];
    }
}
