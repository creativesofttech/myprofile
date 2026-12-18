<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\SeoMetadata;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/** Manages persisted per-entity SEO metadata and fallback resolution. */
class SeoMetadataService
{
    public function __construct(private readonly WebpImageService $images) {}

    public function find(string $entityType, string $entityKey): ?SeoMetadata
    {
        return SeoMetadata::query()
            ->where('entity_type', $entityType)
            ->where('entity_key', $entityKey)
            ->first();
    }

    public function save(
        string $entityType,
        string $entityKey,
        array $data,
        ?UploadedFile $ogImage = null,
        ?UploadedFile $twitterImage = null,
    ): SeoMetadata {
        $metadata = SeoMetadata::query()->firstOrNew([
            'entity_type' => $entityType,
            'entity_key' => $entityKey,
        ]);

        $oldOg = $metadata->og_image;
        $oldTw = $metadata->twitter_image;
        $removeOg = (bool) ($data['remove_og_image'] ?? false);
        $removeTw = (bool) ($data['remove_twitter_image'] ?? false);

        unset($data['remove_og_image'], $data['remove_twitter_image'], $data['og_image'], $data['twitter_image']);

        $data['og_image_source'] = $data['og_image_source'] ?? 'default';
        $data['twitter_use_og'] = (bool) ($data['twitter_use_og'] ?? true);
        $data['twitter_image_source'] = $data['twitter_image_source'] ?? 'og';

        if ($ogImage) {
            $data['og_image'] = $this->images->store($ogImage, 'seo');
        } elseif ($removeOg) {
            $data['og_image'] = null;
        }

        if ($twitterImage) {
            $data['twitter_image'] = $this->images->store($twitterImage, 'seo');
        } elseif ($removeTw) {
            $data['twitter_image'] = null;
        }

        $metadata->fill($data)->save();

        if (($ogImage || $removeOg) && $oldOg) {
            Storage::disk('public')->delete($oldOg);
        }

        if (($twitterImage || $removeTw) && $oldTw) {
            Storage::disk('public')->delete($oldTw);
        }

        return $metadata->refresh();
    }

    public function delete(string $entityType, string $entityKey): void
    {
        $metadata = $this->find($entityType, $entityKey);

        if (! $metadata) {
            return;
        }

        foreach ([$metadata->og_image, $metadata->twitter_image] as $path) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }

        $metadata->delete();
    }

    /** Validation rules for an optional nested `seo` payload. */
    public static function rules(): array
    {
        return [
            'seo' => ['sometimes', 'array'],
            'seo.meta_title' => ['nullable', 'string', 'max:255'],
            'seo.meta_description' => ['nullable', 'string', 'max:1000'],
            'seo.meta_keywords' => ['nullable', 'string', 'max:1000'],
            'seo.og_title' => ['nullable', 'string', 'max:255'],
            'seo.og_description' => ['nullable', 'string', 'max:1000'],
            'seo.og_image_source' => ['nullable', 'in:default,featured,custom'],
            'seo.og_image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'seo.remove_og_image' => ['sometimes', 'boolean'],
            'seo.twitter_use_og' => ['sometimes', 'boolean'],
            'seo.twitter_title' => ['nullable', 'string', 'max:255'],
            'seo.twitter_description' => ['nullable', 'string', 'max:1000'],
            'seo.twitter_image_source' => ['nullable', 'in:og,featured,custom'],
            'seo.twitter_image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'seo.remove_twitter_image' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Resolve rendered <meta> / OpenGraph / Twitter values for a blog post.
     *
     * @return array<string, string|null>
     */
    public function resolveForPost(BlogPost $post, ?string $defaultImage = null): array
    {
        $seo = $post->seoMetadata;
        $featuredUrl = $post->featured_image_url;

        $metaTitle = trim((string) ($seo?->meta_title ?: "{$post->title} — Blog | Rukhumuddin Profile"));
        $metaDescription = trim((string) ($seo?->meta_description ?: $post->intro));
        $metaKeywords = trim((string) ($seo?->meta_keywords ?? ''));

        $ogTitle = trim((string) ($seo?->og_title ?: $metaTitle));
        $ogDescription = trim((string) ($seo?->og_description ?: $metaDescription));

        $ogSource = $seo?->og_image_source ?: ($featuredUrl ? 'featured' : 'default');
        $ogImage = match ($ogSource) {
            'custom' => $seo?->og_image_url ?: $featuredUrl ?: $defaultImage,
            'featured' => $featuredUrl ?: $defaultImage,
            default => $defaultImage ?: $featuredUrl,
        };

        $twitterUseOg = $seo ? (bool) $seo->twitter_use_og : true;
        $twitterTitle = $twitterUseOg ? $ogTitle : trim((string) ($seo?->twitter_title ?: $ogTitle));
        $twitterDescription = $twitterUseOg ? $ogDescription : trim((string) ($seo?->twitter_description ?: $ogDescription));
        $twitterImage = $ogImage;

        if (! $twitterUseOg) {
            $twitterSource = $seo?->twitter_image_source ?: 'og';
            $twitterImage = match ($twitterSource) {
                'custom' => $seo?->twitter_image_url ?: $ogImage,
                'featured' => $featuredUrl ?: $ogImage,
                default => $ogImage,
            };
        }

        return [
            'title' => $metaTitle,
            'description' => $metaDescription,
            'keywords' => $metaKeywords !== '' ? $metaKeywords : null,
            'og_title' => $ogTitle,
            'og_description' => $ogDescription,
            'og_image' => $ogImage,
            'og_type' => 'article',
            'twitter_title' => $twitterTitle,
            'twitter_description' => $twitterDescription,
            'twitter_image' => $twitterImage,
        ];
    }
}
