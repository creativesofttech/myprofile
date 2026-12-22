<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'title',
    'slug',
    'intro',
    'content',
    'featured_image',
    'status',
    'published_at',
])]
class BlogPost extends Model
{
    protected $appends = ['featured_image_url'];

    public function getFeaturedImageUrlAttribute(): ?string
    {
        return $this->featured_image ? asset('storage/'.$this->featured_image) : null;
    }

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        $now = now();

        return $query->where(function (Builder $outer) use ($now): void {
            $outer
                ->where(function (Builder $published) use ($now): void {
                    $published
                        ->where('status', 'published')
                        ->where(function (Builder $time) use ($now): void {
                            $time->whereNull('published_at')->orWhere('published_at', '<=', $now);
                        });
                })
                ->orWhere(function (Builder $scheduled) use ($now): void {
                    $scheduled
                        ->where('status', 'scheduled')
                        ->whereNotNull('published_at')
                        ->where('published_at', '<=', $now);
                });
        });
    }

    public function scopeScheduledFuture(Builder $query): Builder
    {
        return $query
            ->whereIn('status', ['scheduled', 'published'])
            ->whereNotNull('published_at')
            ->where('published_at', '>', now());
    }

    public function isScheduled(): bool
    {
        return in_array($this->status, ['scheduled', 'published'], true)
            && $this->published_at !== null
            && $this->published_at->gt(now());
    }

    public function isLive(): bool
    {
        if ($this->status === 'published') {
            return $this->published_at === null || $this->published_at->lte(now());
        }

        if ($this->status === 'scheduled') {
            return $this->published_at !== null && $this->published_at->lte(now());
        }

        return false;
    }

    public function effectiveStatus(): string
    {
        if ($this->isScheduled()) {
            return 'scheduled';
        }

        return $this->isLive() ? 'published' : 'draft';
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(BlogCategory::class, 'blog_post_categories')->withTimestamps();
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(BlogTag::class, 'blog_post_tags')->withTimestamps();
    }

    public function seoMetadata(): HasOne
    {
        return $this->hasOne(SeoMetadata::class, 'entity_key', 'id')->where('entity_type', 'post');
    }

    public function readMinutes(): int
    {
        $words = str_word_count(strip_tags((string) $this->content));

        return max(1, (int) ceil($words / 200));
    }
}
