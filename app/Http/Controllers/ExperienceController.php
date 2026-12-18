<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function index(Request $request): View
    {
        return view('experiences.index', [
            'user' => $request->user(),
            'experiences' => Experience::sortChronologically(Experience::query()->get()),
        ]);
    }

    public function create(Request $request): View
    {
        return view('experiences.create', [
            'user' => $request->user(),
            'months' => $this->months(),
        ]);
    }

    public function edit(Request $request, Experience $experience): View
    {
        return view('experiences.edit', [
            'user' => $request->user(),
            'experience' => $experience,
            'months' => $this->months(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Experience::query()->create($this->validateExperience($request));

        return redirect()
            ->route('admin.experiences.index')
            ->with('status', 'Experience added successfully.');
    }

    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $experience->update($this->validateExperience($request));

        return redirect()
            ->route('admin.experiences.index')
            ->with('status', 'Experience updated successfully.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        return redirect()
            ->route('admin.experiences.index')
            ->with('status', 'Experience deleted successfully.');
    }

    private function validateExperience(Request $request): array
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'worked_from_month' => ['required', 'string', 'max:20'],
            'worked_from_year' => ['required', 'integer', 'digits:4', 'min:1950', 'max:2100'],
            'worked_to_month' => ['nullable', 'string', 'max:20'],
            'worked_to_year' => ['nullable', 'integer', 'digits:4', 'min:1950', 'max:2100'],
            'is_present' => ['nullable', 'boolean'],
            'designation' => ['required', 'string', 'max:255'],
            'roles_and_responsibilities' => ['nullable', 'string', 'max:5000'],
            'ctc' => ['nullable', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
            'show_description_on_resume' => ['nullable', 'boolean'],
        ]);

        $validated['is_present'] = $request->boolean('is_present');
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;
        $validated['show_description_on_resume'] = $request->has('show_description_on_resume')
            ? $request->boolean('show_description_on_resume')
            : true;

        if ($validated['is_present']) {
            $validated['worked_to_month'] = null;
            $validated['worked_to_year'] = null;
        }

        $roles = $validated['roles_and_responsibilities'] ?? null;

        if ($roles === null || trim(strip_tags($roles)) === '') {
            $validated['roles_and_responsibilities'] = null;
        }

        return $validated;
    }

    private function months(): array
    {
        return [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December',
        ];
    }
}
