<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'first_name',
    'last_name',
    'title',
    'about_me',
    'personal_email',
    'professional_email',
    'experience',
    'phone_number',
    'alternate_number',
    'city',
    'state',
    'country',
    'github_account',
    'linkedin_profile',
    'indeed_profile',
    'instagram',
    'avatar_path',
    'resume_path',
])]
class Profile extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
