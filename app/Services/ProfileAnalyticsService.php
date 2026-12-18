<?php

namespace App\Services;

use App\Models\ProfileView;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileAnalyticsService
{
    public const RANGES = [
        'month' => 'This Month',
        '7d' => 'Last 7 Days',
        '30d' => 'Last 30 Days',
        'year' => 'This Year',
    ];

    private const MAX_DURATION_SECONDS = 1800;

    public function recordView(Request $request, string $page): ?string
    {
        if (Auth::check()) {
            return null;
        }

        $userAgent = (string) $request->userAgent();

        if ($this->isBot($userAgent)) {
            return null;
        }

        $visitorHash = hash(
            'sha256',
            ($request->ip() ?? 'unknown').'|'.substr($userAgent, 0, 255).'|'.config('app.key'),
        );

        $view = ProfileView::query()->create([
            'visitor_hash' => $visitorHash,
            'page' => $page,
            'duration_seconds' => 0,
            'viewed_at' => now(),
        ]);

        return $this->signViewId($view->id);
    }

    public function recordDuration(string $token, int $seconds): bool
    {
        $viewId = $this->verifyToken($token);

        if ($viewId === null) {
            return false;
        }

        $bounded = max(0, min($seconds, self::MAX_DURATION_SECONDS));

        $view = ProfileView::query()->find($viewId);

        if ($view === null) {
            return false;
        }

        if ($bounded > $view->duration_seconds) {
            $view->update(['duration_seconds' => $bounded]);
        }

        return true;
    }

    /**
     * @return array{
     *     range: string,
     *     rangeLabel: string,
     *     labels: array<int, string>,
     *     values: array<int, int>,
     *     totalViews: int,
     *     uniqueVisitors: int,
     *     avgSeconds: int,
     *     avgTimeFormatted: string
     * }
     */
    public function dashboardSummary(string $range = 'month'): array
    {
        if (! array_key_exists($range, self::RANGES)) {
            $range = 'month';
        }

        $now = CarbonImmutable::now();

        [$start, $end, $groupByMonth] = match ($range) {
            '7d' => [$now->subDays(6)->startOfDay(), $now->endOfDay(), false],
            '30d' => [$now->subDays(29)->startOfDay(), $now->endOfDay(), false],
            'year' => [$now->startOfYear(), $now->endOfYear(), true],
            default => [$now->startOfMonth(), $now->endOfMonth(), false],
        };

        $views = ProfileView::query()
            ->whereBetween('viewed_at', [$start, $end])
            ->get(['visitor_hash', 'duration_seconds', 'viewed_at']);

        $totalViews = $views->count();
        $uniqueVisitors = $views->pluck('visitor_hash')->unique()->count();

        $timedViews = $views->filter(fn (ProfileView $view): bool => $view->duration_seconds > 0);
        $avgSeconds = $timedViews->isNotEmpty()
            ? (int) round($timedViews->avg('duration_seconds'))
            : 0;

        [$labels, $values] = $this->buildSeries($views, $start, $end, $groupByMonth);

        return [
            'range' => $range,
            'rangeLabel' => self::RANGES[$range],
            'labels' => $labels,
            'values' => $values,
            'totalViews' => $totalViews,
            'uniqueVisitors' => $uniqueVisitors,
            'avgSeconds' => $avgSeconds,
            'avgTimeFormatted' => $this->formatDuration($avgSeconds),
        ];
    }

    private function buildSeries(iterable $views, CarbonImmutable $start, CarbonImmutable $end, bool $groupByMonth): array
    {
        $buckets = [];
        $cursor = $start;

        if ($groupByMonth) {
            while ($cursor->lte($end)) {
                $key = $cursor->format('Y-m');
                $buckets[$key] = ['label' => $cursor->format('M'), 'count' => 0];
                $cursor = $cursor->addMonth();
            }

            foreach ($views as $view) {
                $key = $view->viewed_at->format('Y-m');
                if (isset($buckets[$key])) {
                    $buckets[$key]['count']++;
                }
            }
        } else {
            while ($cursor->lte($end)) {
                $key = $cursor->format('Y-m-d');
                $buckets[$key] = ['label' => $cursor->format('M j'), 'count' => 0];
                $cursor = $cursor->addDay();
            }

            foreach ($views as $view) {
                $key = $view->viewed_at->format('Y-m-d');
                if (isset($buckets[$key])) {
                    $buckets[$key]['count']++;
                }
            }
        }

        return [
            array_column($buckets, 'label'),
            array_column($buckets, 'count'),
        ];
    }

    private function formatDuration(int $seconds): string
    {
        if ($seconds <= 0) {
            return '0s';
        }

        $minutes = intdiv($seconds, 60);
        $remaining = $seconds % 60;

        if ($minutes === 0) {
            return "{$remaining}s";
        }

        return "{$minutes}m {$remaining}s";
    }

    private function signViewId(int $viewId): string
    {
        $signature = hash_hmac('sha256', (string) $viewId, (string) config('app.key'));

        return "{$viewId}|{$signature}";
    }

    private function verifyToken(string $token): ?int
    {
        $parts = explode('|', $token, 2);

        if (count($parts) !== 2 || ! ctype_digit($parts[0])) {
            return null;
        }

        $expected = hash_hmac('sha256', $parts[0], (string) config('app.key'));

        if (! hash_equals($expected, $parts[1])) {
            return null;
        }

        return (int) $parts[0];
    }

    private function isBot(string $userAgent): bool
    {
        if ($userAgent === '') {
            return false;
        }

        return (bool) preg_match(
            '/bot|crawl|spider|slurp|mediapartners|bingpreview|facebookexternalhit|whatsapp|telegrambot|headlesschrome/i',
            $userAgent,
        );
    }
}
