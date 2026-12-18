<?php

namespace App\Http\Controllers;

use App\Services\ProfileAnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AnalyticsController extends Controller
{
    public function __construct(
        private readonly ProfileAnalyticsService $analytics,
    ) {}

    public function recordDuration(Request $request): Response
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'integer', 'min:0', 'max:1800'],
        ]);

        $this->analytics->recordDuration($validated['token'], (int) $validated['duration']);

        return response()->noContent();
    }
}
