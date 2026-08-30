<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'company_name',
    'city',
    'state',
    'worked_from_month',
    'worked_from_year',
    'worked_to_month',
    'worked_to_year',
    'is_present',
    'designation',
    'roles_and_responsibilities',
    'ctc',
])]
class Experience extends Model
{
    protected function casts(): array
    {
        return [
            'is_present' => 'boolean',
        ];
    }
}
