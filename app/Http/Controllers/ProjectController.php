<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\WebpImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        private readonly WebpImageService $webpImageService,
    ) {}

    public function index(Request $request): View
    {
        return view('projects.index', [
            'user' => $request->user(),
            'projects' => Project::query()->latest()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('projects.create', [
            'user' => $request->user(),
        ]);
    }

    public function edit(Request $request, Project $project): View
    {
        return view('projects.edit', [
            'user' => $request->user(),
            'project' => $project,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProject($request, featuredImageRequired: true);

        Project::query()->create($this->buildProjectPayload($request, $validated));

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Project created successfully.');
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $this->validateProject($request, featuredImageRequired: false);

        $project->update($this->buildProjectPayload($request, $validated, $project));

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Project updated successfully.');
    }

    private function validateProject(Request $request, bool $featuredImageRequired): array
    {
        return $request->validate([
            'project_title' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'url:http,https', 'max:255'],
            'client' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:80'],
            'client_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'featured_image' => [$featuredImageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'tech_stack' => ['required', 'array', 'min:1'],
            'tech_stack.*' => ['required', 'string', 'max:80'],
            'is_active' => ['nullable', 'boolean'],
            'featured' => ['nullable', 'boolean'],
        ]);
    }

    private function buildProjectPayload(Request $request, array $validated, ?Project $project = null): array
    {
        $validated['category'] = trim((string) ($validated['category'] ?? '')) ?: null;
        $validated['tech_stack'] = collect($validated['tech_stack'])
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->values()
            ->all();

        if ($request->hasFile('client_logo')) {
            if ($project?->client_logo_path) {
                Storage::disk('public')->delete($project->client_logo_path);
            }

            $validated['client_logo_path'] = $this->webpImageService->store($request->file('client_logo'), 'projects/client-logos');
        }

        if ($request->hasFile('featured_image')) {
            if ($project?->featured_image_path) {
                Storage::disk('public')->delete($project->featured_image_path);
            }

            $validated['featured_image_path'] = $this->webpImageService->store($request->file('featured_image'), 'projects/featured-images');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['featured'] = $request->boolean('featured');

        unset($validated['client_logo'], $validated['featured_image']);

        return $validated;
    }
}
