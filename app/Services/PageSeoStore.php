<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/** Persists per-page SEO overrides in a git-ignored JSON file under storage/app/data. */
class PageSeoStore
{
    public const PAGES = [
        'about' => ['label' => 'About / Home', 'path' => '/'],
        'experience' => ['label' => 'Experience', 'path' => '/experience'],
        'education' => ['label' => 'Education', 'path' => '/education'],
        'projects' => ['label' => 'Projects', 'path' => '/projects'],
        'ai-studio' => ['label' => 'AI Studio', 'path' => '/ai-studio'],
        'blog' => ['label' => 'Blog Listing', 'path' => '/blog'],
        'contact' => ['label' => 'Contact', 'path' => '/contact'],
    ];

    private string $path;

    public function __construct(?string $path = null)
    {
        $this->path = $path ?? storage_path('app/data/page-seo.json');
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        if (! File::exists($this->path)) {
            return [];
        }

        $decoded = json_decode(File::get($this->path), true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(string $page): ?array
    {
        $entry = $this->all()[$page] ?? null;

        return is_array($entry) ? $entry : null;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function save(string $page, array $data): array
    {
        $all = $this->all();
        $existing = is_array($all[$page] ?? null) ? $all[$page] : [];

        $merged = array_merge($existing, $data, [
            'updated_at' => now()->toIso8601String(),
        ]);

        $all[$page] = $merged;
        $this->writeAll($all);

        return $merged;
    }

    public function reset(string $page): void
    {
        $all = $this->all();
        $existing = is_array($all[$page] ?? null) ? $all[$page] : null;

        if (! $existing) {
            return;
        }

        foreach (['og_image', 'twitter_image'] as $field) {
            $path = $existing[$field] ?? null;
            if (is_string($path) && $path !== '') {
                Storage::disk('public')->delete($path);
            }
        }

        unset($all[$page]);
        $this->writeAll($all);
    }

    /**
     * @param  array<string, array<string, mixed>>  $all
     */
    private function writeAll(array $all): void
    {
        File::ensureDirectoryExists(dirname($this->path));
        File::put(
            $this->path,
            json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE).PHP_EOL,
            lock: true,
        );
    }
}
