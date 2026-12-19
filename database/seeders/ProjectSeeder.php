<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'key' => 'interiorchoose',
                'match_titles' => ['Interior Choose', 'InteriorChoose'],
                'project_title' => 'Interior Choose',
                'url' => 'https://interiorchoose.com/',
                'client' => 'FTL Enterprises Limited',
                'category' => 'Business',
                'tech_stack' => ['PHP', 'WordPress', 'Elementor'],
                'featured_file' => 'interiorchoose-full.webp',
                'logo_file' => 'interiorchoose-logo.webp',
            ],
            [
                'key' => 'magickaro',
                'match_titles' => ['MagicKaro'],
                'project_title' => 'MagicKaro',
                'url' => 'https://magickaro.com/',
                'client' => 'MagicKaro',
                'category' => 'Business',
                'tech_stack' => ['Laravel', 'Nuxt', 'Animejs', 'Tailwindcss'],
                'featured_file' => 'magickaro-full.webp',
                'logo_file' => 'magickaro-logo.webp',
            ],
            [
                'key' => 'everva',
                'match_titles' => ['EVERVA'],
                'project_title' => 'EVERVA',
                'url' => 'https://myeverva.com/',
                'client' => 'EVERVA',
                'category' => 'Ecommerce',
                'tech_stack' => ['Wocommerce', 'PHP', 'Wordpress'],
                'featured_file' => 'everva-full.webp',
                'logo_file' => 'everva-logo.webp',
            ],
        ];

        $disk = Storage::disk('public');

        foreach ($projects as $item) {
            foreach ([$item['featured_file'], $item['logo_file']] as $file) {
                if (! is_readable(database_path('seeders/assets/projects/'.$file))) {
                    throw new RuntimeException('Missing project seed asset: '.$file);
                }
            }
        }

        DB::transaction(function () use ($projects, $disk): void {
            foreach ($projects as $item) {
                $featuredPath = 'projects/featured-images/seeded-'.$item['featured_file'];
                $logoPath = 'projects/client-logos/seeded-'.$item['logo_file'];

                if (! $disk->exists($featuredPath)) {
                    $disk->put($featuredPath, (string) file_get_contents(database_path('seeders/assets/projects/'.$item['featured_file'])));
                }

                if (! $disk->exists($logoPath)) {
                    $disk->put($logoPath, (string) file_get_contents(database_path('seeders/assets/projects/'.$item['logo_file'])));
                }

                $existing = Project::query()
                    ->whereIn('project_title', $item['match_titles'])
                    ->first();

                if ($existing) {
                    $updates = [];

                    if (! $existing->category) {
                        $updates['category'] = $item['category'];
                    }

                    if (! $existing->client_logo_path) {
                        $updates['client_logo_path'] = $logoPath;
                    }

                    if (! $existing->featured_image_path || ! $disk->exists($existing->featured_image_path)) {
                        $updates['featured_image_path'] = $featuredPath;
                    }

                    if ($updates !== []) {
                        $existing->update($updates);
                    }

                    continue;
                }

                Project::query()->create([
                    'project_title' => $item['project_title'],
                    'url' => $item['url'],
                    'client' => $item['client'],
                    'category' => $item['category'],
                    'client_logo_path' => $logoPath,
                    'featured_image_path' => $featuredPath,
                    'tech_stack' => $item['tech_stack'],
                    'is_active' => true,
                    'featured' => true,
                ]);
            }
        });
    }
}
