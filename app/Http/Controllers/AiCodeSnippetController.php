<?php

namespace App\Http\Controllers;

use App\Models\AiCodeSnippet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AiCodeSnippetController extends Controller
{
    public const CATEGORIES = [
        'Laravel',
        'Vue / Tailwind',
        'Node.js',
        'LLM Prompts',
        'JSON Schemas',
        'SQL & Performance',
    ];

    public const LANGUAGES = [
        'php' => 'PHP / Laravel',
        'vue' => 'Vue SFC',
        'javascript' => 'JavaScript',
        'json' => 'JSON',
        'sql' => 'SQL',
        'markdown' => 'Prompt / Markdown',
    ];

    public function index(Request $request): View
    {
        return view('ai-studio.snippets.index', [
            'user' => $request->user(),
            'snippets' => AiCodeSnippet::query()->orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('ai-studio.snippets.create', [
            'user' => $request->user(),
            'categories' => self::CATEGORIES,
            'languages' => self::LANGUAGES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSnippet($request);

        AiCodeSnippet::query()->create($this->buildPayload($request, $validated));

        return redirect()
            ->route('admin.ai-code-snippets.index')
            ->with('status', 'AI code snippet created successfully.');
    }

    public function edit(Request $request, AiCodeSnippet $aiCodeSnippet): View
    {
        return view('ai-studio.snippets.edit', [
            'user' => $request->user(),
            'snippet' => $aiCodeSnippet,
            'categories' => self::CATEGORIES,
            'languages' => self::LANGUAGES,
        ]);
    }

    public function update(Request $request, AiCodeSnippet $aiCodeSnippet): RedirectResponse
    {
        $validated = $this->validateSnippet($request);

        $aiCodeSnippet->update($this->buildPayload($request, $validated, $aiCodeSnippet));

        return redirect()
            ->route('admin.ai-code-snippets.index')
            ->with('status', 'AI code snippet updated successfully.');
    }

    public function destroy(AiCodeSnippet $aiCodeSnippet): RedirectResponse
    {
        $aiCodeSnippet->delete();

        return redirect()
            ->route('admin.ai-code-snippets.index')
            ->with('status', 'AI code snippet deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateSnippet(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:191'],
            'category' => ['required', 'string', 'max:80'],
            'language' => ['required', 'string', 'max:40'],
            'summary' => ['required', 'string', 'max:2000'],
            'code' => ['required', 'string', 'max:50000'],
            'prompt_used' => ['nullable', 'string', 'max:3000'],
            'related_blog_slug' => ['nullable', 'string', 'max:191'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildPayload(Request $request, array $validated, ?AiCodeSnippet $existing = null): array
    {
        $slugSource = trim((string) ($validated['slug'] ?? '')) ?: $validated['title'];
        $validated['slug'] = $this->uniqueSlug($slugSource, $existing);
        $validated['related_blog_slug'] = trim((string) ($validated['related_blog_slug'] ?? '')) ?: null;
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    private function uniqueSlug(string $value, ?AiCodeSnippet $existing = null): string
    {
        $base = Str::limit(Str::slug($value) ?: 'snippet', 180, '');
        $slug = $base;

        for (
            $i = 2;
            AiCodeSnippet::query()
                ->where('slug', $slug)
                ->when($existing, fn ($q) => $q->whereKeyNot($existing->getKey()))
                ->exists();
            $i++
        ) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
