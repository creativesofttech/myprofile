<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class SkillsStore
{
    public const CATEGORIES = [
        'frontend' => 'Frontend',
        'backend' => 'Backend',
        'database' => 'Database',
        'ai' => 'AI',
        'tools' => 'Tools & CMS',
    ];

    private string $path;

    public function __construct(?string $path = null)
    {
        $this->path = $path ?? database_path('data/skills.json');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(): array
    {
        if (! File::exists($this->path)) {
            return [];
        }

        $decoded = json_decode(File::get($this->path), true);

        if (! is_array($decoded)) {
            return [];
        }

        $categoryOrder = array_flip(array_keys(self::CATEGORIES));

        usort($decoded, function (array $a, array $b) use ($categoryOrder): int {
            return [
                $categoryOrder[$a['category'] ?? ''] ?? 999,
                (int) ($a['sort_order'] ?? 0),
                (int) ($a['id'] ?? 0),
            ] <=> [
                $categoryOrder[$b['category'] ?? ''] ?? 999,
                (int) ($b['sort_order'] ?? 0),
                (int) ($b['id'] ?? 0),
            ];
        });

        return array_values($decoded);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function active(): array
    {
        return array_values(array_filter(
            $this->all(),
            fn (array $item): bool => (bool) ($item['is_active'] ?? true),
        ));
    }

    /**
     * @return array<int, array{label: string, level: int}>
     */
    public function featuredForSidebar(): array
    {
        $featured = array_values(array_filter(
            $this->active(),
            fn (array $item): bool => (bool) ($item['is_featured'] ?? false),
        ));

        usort($featured, fn (array $a, array $b): int => [
            (int) ($a['sort_order'] ?? 0),
            -((int) ($a['proficiency'] ?? 0)),
            (int) ($a['id'] ?? 0),
        ] <=> [
            (int) ($b['sort_order'] ?? 0),
            -((int) ($b['proficiency'] ?? 0)),
            (int) ($b['id'] ?? 0),
        ]);

        return array_map(fn (array $item): array => [
            'label' => $item['name'],
            'level' => (int) ($item['proficiency'] ?? 80),
        ], $featured);
    }

    /**
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function grouped(?array $items = null): array
    {
        $source = $items ?? $this->all();
        $groups = [];

        foreach (self::CATEGORIES as $key => $label) {
            $categoryItems = array_values(array_filter(
                $source,
                fn (array $item): bool => ($item['category'] ?? null) === $key,
            ));

            if ($categoryItems !== []) {
                $groups[$key] = [
                    'key' => $key,
                    'label' => $label,
                    'items' => $categoryItems,
                ];
            }
        }

        return $groups;
    }

    /**
     * @return array<int, array{key: string, label: string, items: array<int, array<string, mixed>>}>
     */
    public function activeGrouped(): array
    {
        return array_values($this->grouped($this->active()));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        foreach ($this->all() as $item) {
            if ((int) ($item['id'] ?? 0) === $id) {
                return $item;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    public function create(array $attributes): array
    {
        $items = $this->all();
        $nextId = empty($items)
            ? 1
            : max(array_map(fn (array $item): int => (int) ($item['id'] ?? 0), $items)) + 1;

        $entry = $this->normalizeEntry($nextId, $attributes);
        $items[] = $entry;
        $this->persist($items);

        return $entry;
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>|null
     */
    public function update(int $id, array $attributes): ?array
    {
        $items = $this->all();
        $updated = null;

        foreach ($items as $index => $item) {
            if ((int) ($item['id'] ?? 0) === $id) {
                $updated = $this->normalizeEntry($id, $attributes);
                $items[$index] = $updated;
                break;
            }
        }

        if ($updated === null) {
            return null;
        }

        $this->persist($items);

        return $updated;
    }

    public function delete(int $id): bool
    {
        $items = $this->all();
        $filtered = array_values(array_filter(
            $items,
            fn (array $item): bool => (int) ($item['id'] ?? 0) !== $id,
        ));

        if (count($filtered) === count($items)) {
            return false;
        }

        $this->persist($filtered);

        return true;
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function normalizeEntry(int $id, array $attributes): array
    {
        return [
            'id' => $id,
            'name' => trim((string) $attributes['name']),
            'category' => (string) $attributes['category'],
            'proficiency' => filled($attributes['proficiency'] ?? null) ? (int) $attributes['proficiency'] : null,
            'is_featured' => (bool) ($attributes['is_featured'] ?? false),
            'is_active' => (bool) ($attributes['is_active'] ?? true),
            'sort_order' => filled($attributes['sort_order'] ?? null) ? (int) $attributes['sort_order'] : 0,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    private function persist(array $items): void
    {
        File::ensureDirectoryExists(dirname($this->path));
        File::put(
            $this->path,
            json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES).PHP_EOL,
        );
    }
}
