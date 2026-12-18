<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'entity_type',
    'entity_key',
    'meta_title',
    'meta_description',
    'meta_keywords',
    'og_title',
    'og_description',
    'og_image_source',
    'og_image',
    'twitter_use_og',
    'twitter_title',
    'twitter_description',
    'twitter_image_source',
    'twitter_image',
])]
class SeoMetadata extends Model
{
    protected $table = 'seo_metadata';

    protected $appends = ['og_image_url', 'twitter_image_url'];

    public function getOgImageUrlAttribute(): ?string
    {
        return $this->og_image ? asset('storage/'.$this->og_image) : null;
    }

    public function getTwitterImageUrlAttribute(): ?string
    {
        return $this->twitter_image ? asset('storage/'.$this->twitter_image) : null;
    }

    protected function casts(): array
    {
        return [
            'twitter_use_og' => 'boolean',
        ];
    }
}
