<?php

namespace App\Http\Controllers;

use App\Models\AiSocialPost;
use App\Services\WebpImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AiSocialPostController extends Controller
{
    public const POST_TYPES = [
        'Carousel',
        'Single Post',
        'Reel Cover',
        'Story Creative',
        'Brand Campaign',
    ];

    public function __construct(
        private readonly WebpImageService $webpImageService,
    ) {}

    public function index(Request $request): View
    {
        return view('ai-studio.social.index', [
            'user' => $request->user(),
            'posts' => AiSocialPost::query()->orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('ai-studio.social.create', [
            'user' => $request->user(),
            'postTypes' => self::POST_TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePost($request, imageRequired: true);

        AiSocialPost::query()->create($this->buildPayload($request, $validated));

        return redirect()
            ->route('admin.ai-social-posts.index')
            ->with('status', 'AI social post added successfully.');
    }

    public function edit(Request $request, AiSocialPost $aiSocialPost): View
    {
        return view('ai-studio.social.edit', [
            'user' => $request->user(),
            'post' => $aiSocialPost,
            'postTypes' => self::POST_TYPES,
        ]);
    }

    public function update(Request $request, AiSocialPost $aiSocialPost): RedirectResponse
    {
        $validated = $this->validatePost($request, imageRequired: false);

        $aiSocialPost->update($this->buildPayload($request, $validated, $aiSocialPost));

        return redirect()
            ->route('admin.ai-social-posts.index')
            ->with('status', 'AI social post updated successfully.');
    }

    public function destroy(AiSocialPost $aiSocialPost): RedirectResponse
    {
        $imagePath = $aiSocialPost->image_path;
        $aiSocialPost->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('admin.ai-social-posts.index')
            ->with('status', 'AI social post deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePost(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'client_name' => ['required', 'string', 'max:255'],
            'instagram_username' => ['required', 'string', 'max:120'],
            'instagram_url' => ['required', 'url:http,https', 'max:255'],
            'post_type' => ['required', 'string', 'max:60'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:3000'],
            'prompt_used' => ['nullable', 'string', 'max:3000'],
            'tools_used_input' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildPayload(Request $request, array $validated, ?AiSocialPost $existing = null): array
    {
        $validated['instagram_username'] = ltrim(trim((string) $validated['instagram_username']), '@');
        $validated['tools_used'] = collect(explode(',', (string) ($validated['tools_used_input'] ?? '')))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->unique()
            ->values()
            ->all();

        if ($request->hasFile('image')) {
            if ($existing?->image_path) {
                Storage::disk('public')->delete($existing->image_path);
            }

            $validated['image_path'] = $this->webpImageService->store($request->file('image'), 'ai-studio/social-posts');
        }

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');

        unset($validated['image'], $validated['tools_used_input']);

        return $validated;
    }
}
