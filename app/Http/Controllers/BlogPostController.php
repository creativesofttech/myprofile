<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveBlogPostRequest;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Services\SeoMetadataService;
use App\Services\WebpImageService;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $query = BlogPost::query()
            ->with(['categories:id,name,slug', 'tags:id,name,slug'])
            ->latest('updated_at')
            ->latest('id');

        if ($status === 'published') {
            $query->published();
        } elseif ($status === 'scheduled') {
            $query->scheduledFuture();
        } elseif ($status === 'draft') {
            $query->where('status', 'draft');
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('intro', 'like', "%{$search}%");
            });
        }

        return view('blogs.posts.index', [
            'user' => $request->user(),
            'posts' => $query->paginate(15)->withQueryString(),
            'search' => $search,
            'status' => $status,
            'stats' => [
                'total' => BlogPost::query()->count(),
                'published' => BlogPost::query()->published()->count(),
                'scheduled' => BlogPost::query()->scheduledFuture()->count(),
                'draft' => BlogPost::query()->where('status', 'draft')->count(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        return view('blogs.posts.create', [
            'user' => $request->user(),
            'categories' => BlogCategory::query()->orderBy('name')->get(),
            'tags' => BlogTag::query()->orderBy('name')->get(),
        ]);
    }

    public function store(
        SaveBlogPostRequest $request,
        SeoMetadataService $seo,
        WebpImageService $images,
    ): RedirectResponse {
        [$attrs, $categoryIds, $tagIds, $seoData] = $this->splitValidated($request);

        if ($request->hasFile('featured_image')) {
            $attrs['featured_image'] = $images->store($request->file('featured_image'), 'blog-posts');
        }

        $attrs['slug'] = $this->uniqueSlug($attrs['slug']);
        $attrs['published_at'] = $this->resolvePublishedAt($request, $attrs['status']);

        $post = DB::transaction(function () use ($attrs, $categoryIds, $tagIds, $seoData, $request, $seo): BlogPost {
            $post = BlogPost::query()->create($attrs);
            $post->categories()->sync($categoryIds);
            $post->tags()->sync($tagIds);

            if ($seoData !== null) {
                $seo->save(
                    'post',
                    (string) $post->id,
                    $seoData,
                    $request->file('seo.og_image'),
                    $request->file('seo.twitter_image'),
                );
            }

            return $post;
        });

        return redirect()
            ->route('admin.blog-posts.edit', $post)
            ->with('status', 'Blog post created successfully.');
    }

    public function edit(Request $request, BlogPost $blogPost): View
    {
        $blogPost->load(['categories', 'tags', 'seoMetadata']);

        return view('blogs.posts.edit', [
            'user' => $request->user(),
            'post' => $blogPost,
            'seo' => $blogPost->seoMetadata,
            'categories' => BlogCategory::query()->orderBy('name')->get(),
            'tags' => BlogTag::query()->orderBy('name')->get(),
        ]);
    }

    public function update(
        SaveBlogPostRequest $request,
        BlogPost $blogPost,
        SeoMetadataService $seo,
        WebpImageService $images,
    ): RedirectResponse {
        $removeImage = $request->boolean('remove_featured_image');
        [$attrs, $categoryIds, $tagIds, $seoData] = $this->splitValidated($request);
        $previousImage = $blogPost->featured_image;

        if ($request->hasFile('featured_image')) {
            $attrs['featured_image'] = $images->store($request->file('featured_image'), 'blog-posts');
        } elseif ($removeImage) {
            $attrs['featured_image'] = null;
        }

        $attrs['slug'] = $this->uniqueSlug($attrs['slug'], $blogPost);
        $attrs['published_at'] = $this->resolvePublishedAt($request, $attrs['status'], $blogPost->published_at);

        DB::transaction(function () use ($blogPost, $attrs, $categoryIds, $tagIds, $seoData, $request, $seo): void {
            $blogPost->update($attrs);
            $blogPost->categories()->sync($categoryIds);
            $blogPost->tags()->sync($tagIds);

            if ($seoData !== null) {
                $seo->save(
                    'post',
                    (string) $blogPost->id,
                    $seoData,
                    $request->file('seo.og_image'),
                    $request->file('seo.twitter_image'),
                );
            }
        });

        if (($request->hasFile('featured_image') || $removeImage) && $previousImage) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()
            ->route('admin.blog-posts.edit', $blogPost)
            ->with('status', 'Blog post updated successfully.');
    }

    public function destroy(BlogPost $blogPost, SeoMetadataService $seo): RedirectResponse
    {
        $featuredImage = $blogPost->featured_image;

        DB::transaction(function () use ($blogPost, $seo): void {
            $seo->delete('post', (string) $blogPost->id);
            $blogPost->delete();
        });

        if ($featuredImage) {
            Storage::disk('public')->delete($featuredImage);
        }

        return redirect()
            ->route('admin.blog-posts.index')
            ->with('status', 'Blog post deleted.');
    }

    /**
     * @return array{0: array<string, mixed>, 1: array<int, int>, 2: array<int, int>, 3: ?array<string, mixed>}
     */
    private function splitValidated(SaveBlogPostRequest $request): array
    {
        $validated = $request->validated();
        $categoryIds = array_map('intval', $validated['category_ids'] ?? []);
        $tagIds = array_map('intval', $validated['tag_ids'] ?? []);
        $seo = $validated['seo'] ?? null;

        if ($request->input('save_action') === 'publish') {
            $validated['status'] = 'published';
        }

        $validated['slug'] = trim((string) ($validated['slug'] ?? '')) ?: $validated['title'];
        unset(
            $validated['category_ids'],
            $validated['tag_ids'],
            $validated['remove_featured_image'],
            $validated['seo'],
            $validated['featured_image'],
        );

        return [$validated, $categoryIds, $tagIds, $seo];
    }

    private function resolvePublishedAt(
        SaveBlogPostRequest $request,
        string $status,
        ?CarbonInterface $existing = null,
    ): ?CarbonInterface {
        if ($request->input('save_action') === 'publish') {
            return now();
        }

        if ($status === 'draft') {
            return null;
        }

        if ($request->filled('published_at')) {
            return $request->date('published_at');
        }

        return $status === 'published' ? ($existing ?? now()) : null;
    }

    private function uniqueSlug(string $value, ?BlogPost $post = null): string
    {
        $base = Str::limit(Str::slug($value) ?: 'post', 180, '');
        $slug = $base;

        for (
            $i = 2;
            BlogPost::query()
                ->where('slug', $slug)
                ->when($post, fn ($q) => $q->whereKeyNot($post->getKey()))
                ->exists();
            $i++
        ) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
