<?php

namespace App\Http\Controllers;

use App\Services\EducationStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function __construct(
        private readonly EducationStore $educationStore,
    ) {}

    public function index(Request $request): View
    {
        return view('education.index', [
            'user' => $request->user(),
            'educations' => $this->educationStore->all(),
            'jsonFilePath' => 'database/data/education.json',
        ]);
    }

    public function create(Request $request): View
    {
        return view('education.create', [
            'user' => $request->user(),
        ]);
    }

    public function edit(Request $request, int $id): View
    {
        $education = $this->educationStore->find($id);

        abort_if($education === null, 404);

        return view('education.edit', [
            'user' => $request->user(),
            'education' => $education,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->educationStore->create($this->validateEducation($request));

        return redirect()
            ->route('admin.education.index')
            ->with('status', 'Education added successfully.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $updated = $this->educationStore->update($id, $this->validateEducation($request));

        abort_if($updated === null, 404);

        return redirect()
            ->route('admin.education.index')
            ->with('status', 'Education updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $deleted = $this->educationStore->delete($id);

        abort_unless($deleted, 404);

        return redirect()
            ->route('admin.education.index')
            ->with('status', 'Education deleted successfully.');
    }

    private function validateEducation(Request $request): array
    {
        $validated = $request->validate([
            'degree' => ['required', 'string', 'max:255'],
            'institution' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_year' => ['nullable', 'required_without:end_year', 'integer', 'digits:4', 'min:1950', 'max:2100'],
            'end_year' => [
                'nullable',
                'integer',
                'digits:4',
                'min:1950',
                'max:2100',
                Rule::when($request->filled('start_year'), ['gte:start_year']),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        return $validated;
    }
}
