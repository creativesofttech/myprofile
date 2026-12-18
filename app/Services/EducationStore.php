<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class EducationStore
{
    private string $path;

    public function __construct(?string $path = null)
    {
        $this->path = $path ?? database_path('data/education.json');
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

        usort($decoded, function (array $a, array $b): int {
            $aPrimary = (int) ($a['end_year'] ?? $a['start_year'] ?? 0);
            $bPrimary = (int) ($b['end_year'] ?? $b['start_year'] ?? 0);
            $aSecondary = (int) ($a['start_year'] ?? $a['end_year'] ?? 0);
            $bSecondary = (int) ($b['start_year'] ?? $b['end_year'] ?? 0);

            return [$bPrimary, $bSecondary, (int) ($b['id'] ?? 0)]
                <=> [$aPrimary, $aSecondary, (int) ($a['id'] ?? 0)];
        });

        return array_values($decoded);
    }

    /**
     * @param  array<string, mixed>  $item
     */
    public static function formatPeriod(array $item): string
    {
        $startYear = $item['start_year'] ?? null;
        $endYear = $item['end_year'] ?? null;

        if (! empty($startYear) && ! empty($endYear)) {
            return "{$startYear} – {$endYear}";
        }

        if (! empty($startYear)) {
            return "{$startYear} – Present";
        }

        if (! empty($endYear)) {
            return "Till {$endYear}";
        }

        return '';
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
            'degree' => trim((string) $attributes['degree']),
            'institution' => trim((string) $attributes['institution']),
            'location' => filled($attributes['location'] ?? null) ? trim((string) $attributes['location']) : null,
            'start_year' => filled($attributes['start_year'] ?? null) ? (int) $attributes['start_year'] : null,
            'end_year' => filled($attributes['end_year'] ?? null) ? (int) $attributes['end_year'] : null,
            'description' => filled($attributes['description'] ?? null) ? trim((string) $attributes['description']) : null,
            'is_active' => (bool) ($attributes['is_active'] ?? true),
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
