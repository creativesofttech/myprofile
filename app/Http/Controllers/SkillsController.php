<?php

namespace App\Http\Controllers;

use App\Services\SkillsStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SkillsController extends Controller
{
    public function __construct(
        private readonly SkillsStore $skillsStore,
    ) {}

    public function index(Request $request): View
    {
        $skills = $this->skillsStore->all();

        return view('skills.index', [
            'user' => $request->user(),
            'groups' => $this->skillsStore->grouped($skills),
            'totalCount' => count($skills),
            'featuredCount' => count(array_filter($skills, fn (array $item): bool => (bool) ($item['is_featured'] ?? false))),
            'jsonFilePath' => 'database/data/skills.json',
        ]);
    }

    public function create(Request $request): View
    {
        return view('skills.create', [
            'user' => $request->user(),
            'categories' => SkillsStore::CATEGORIES,
        ]);
    }

    public function edit(Request $request, int $id): View
    {
        $skill = $this->skillsStore->find($id);

        abort_if($skill === null, 404);

        return view('skills.edit', [
            'user' => $request->user(),
            'skill' => $skill,
            'categories' => SkillsStore::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->skillsStore->create($this->validateSkill($request));

        return redirect()
            ->route('admin.skills.index')
            ->with('status', 'Skill added successfully.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $updated = $this->skillsStore->update($id, $this->validateSkill($request));

        abort_if($updated === null, 404);

        return redirect()
            ->route('admin.skills.index')
            ->with('status', 'Skill updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $deleted = $this->skillsStore->delete($id);

        abort_unless($deleted, 404);

        return redirect()
            ->route('admin.skills.index')
            ->with('status', 'Skill deleted successfully.');
    }

    private function validateSkill(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', Rule::in(array_keys(SkillsStore::CATEGORIES))],
            'proficiency' => ['nullable', 'integer', 'min:0', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        return $validated;
    }
}
