<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'client_name',
    'instagram_username',
    'instagram_url',
    'post_type',
    'image_path',
    'caption',
    'prompt_used',
    'tools_used',
    'is_featured',
    'is_active',
    'sort_order',
])]
class AiSocialPost extends Model
{
    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'tools_used' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/'.$this->image_path) : null;
    }

    public function formattedHandle(): string
    {
        $handle = ltrim(trim((string) $this->instagram_username), '@');

        return $handle !== '' ? '@'.$handle : '';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
