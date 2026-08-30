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
            'experiences' => Experience::query()
                ->latest('worked_from_year')
                ->latest('worked_from_month')
                ->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('experiences.create', [
            'user' => $request->user(),
            'months' => $this->months(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'worked_from_month' => ['required', 'string', 'max:20'],
            'worked_from_year' => ['required', 'integer', 'digits:4', 'min:1950', 'max:2100'],
            'worked_to_month' => ['nullable', 'string', 'max:20'],
            'worked_to_year' => ['nullable', 'integer', 'digits:4', 'min:1950', 'max:2100'],
            'is_present' => ['nullable', 'boolean'],
            'designation' => ['required', 'string', 'max:255'],
            'roles_and_responsibilities' => ['required', 'string', 'max:5000'],
            'ctc' => ['required', 'string', 'max:120'],
        ]);

        $validated['is_present'] = $request->boolean('is_present');

        if ($validated['is_present']) {
            $validated['worked_to_month'] = null;
            $validated['worked_to_year'] = null;
        }

        Experience::query()->create($validated);

        return redirect()
            ->route('admin.experiences.index')
            ->with('status', 'Experience added successfully.');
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
