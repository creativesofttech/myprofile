<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Services\ProfileAnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ProfileAnalyticsService $analytics,
    ) {}

    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $profile = Profile::query()->first();
        $startOfMonth = now()->startOfMonth();

        $totalProjects = Project::query()->count();
        $projectsThisMonth = Project::query()->where('created_at', '>=', $startOfMonth)->count();
        $featuredActiveProjects = Project::query()->where('is_active', true)->where('featured', true)->count();
        $standardActiveProjects = Project::query()->where('is_active', true)->where('featured', false)->count();
        $inactiveProjects = Project::query()->where('is_active', false)->count();

        $experienceCount = Experience::query()->count();
        $experienceYears = $profile?->experience ?: '10+';

        $totalMessages = ContactMessage::query()->count();
        $messagesThisMonth = ContactMessage::query()->where('created_at', '>=', $startOfMonth)->count();

        $totalBlogs = BlogPost::query()->count();
        $publishedBlogs = BlogPost::query()->published()->count();
        $scheduledBlogs = BlogPost::query()->scheduledFuture()->count();
        $draftBlogs = BlogPost::query()->where('status', 'draft')->count();
        $blogsThisMonth = BlogPost::query()->where('created_at', '>=', $startOfMonth)->count();
        $blogBreakdown = $scheduledBlogs > 0
            ? "{$publishedBlogs} published · {$scheduledBlogs} scheduled · {$draftBlogs} draft"
            : "{$publishedBlogs} published · {$draftBlogs} draft";

        $overviewSegments = [
            ['label' => 'Featured Active', 'count' => $featuredActiveProjects, 'color' => '#5d4cf9', 'dotClass' => 'bg-[#5d4cf9]'],
            ['label' => 'Active Standard', 'count' => $standardActiveProjects, 'color' => '#3764f0', 'dotClass' => 'bg-[#3764f0]'],
            ['label' => 'Inactive', 'count' => $inactiveProjects, 'color' => '#ef962e', 'dotClass' => 'bg-[#ef962e]'],
        ];

        $donutGradient = $this->buildDonutGradient($overviewSegments, $totalProjects);

        $fullName = trim(($profile?->first_name ?? '').' '.($profile?->last_name ?? '')) ?: $user->name;

        return view('dashboard', [
            'user' => $user,
            'welcomeSubtitle' => "Welcome back, {$fullName}",
            'cards' => [
                [
                    'label' => 'Total Projects',
                    'value' => (string) $totalProjects,
                    'note' => 'added this month',
                    'accent' => $projectsThisMonth > 0 ? "+{$projectsThisMonth}" : null,
                    'tone' => 'bg-[linear-gradient(135deg,#5130d7_0%,#5b63ff_100%)]',
                    'icon' => 'folder',
                ],
                [
                    'label' => 'Experience',
                    'value' => $experienceYears,
                    'note' => "{$experienceCount} ".str('company')->plural($experienceCount),
                    'accent' => null,
                    'tone' => 'bg-[linear-gradient(135deg,#244994_0%,#3f6dff_100%)]',
                    'icon' => 'briefcase',
                ],
                [
                    'label' => 'Messages',
                    'value' => (string) $totalMessages,
                    'note' => 'received this month',
                    'accent' => $messagesThisMonth > 0 ? "+{$messagesThisMonth}" : null,
                    'tone' => 'bg-[linear-gradient(135deg,#214f3f_0%,#2d7b4a_100%)]',
                    'icon' => 'mail',
                ],
                [
                    'label' => 'Blogs',
                    'value' => (string) $totalBlogs,
                    'note' => $totalBlogs > 0 ? $blogBreakdown : 'No blog posts yet',
                    'accent' => $blogsThisMonth > 0 ? "+{$blogsThisMonth}" : null,
                    'tone' => 'bg-[linear-gradient(135deg,#715021_0%,#8d6424_100%)]',
                    'icon' => 'doc',
                ],
            ],
            'analytics' => $this->analytics->dashboardSummary((string) $request->query('range', 'month')),
            'ranges' => ProfileAnalyticsService::RANGES,
            'recentMessages' => ContactMessage::query()->latest()->take(4)->get(),
            'totalProjects' => $totalProjects,
            'overviewSegments' => $overviewSegments,
            'donutGradient' => $donutGradient,
            'latestProjects' => Project::query()->latest()->take(3)->get(),
        ]);
    }

    /**
     * @param  array<int, array{label: string, count: int, color: string, dotClass: string}>  $segments
     */
    private function buildDonutGradient(array $segments, int $total): string
    {
        if ($total <= 0) {
            return 'background: #232d4b;';
        }

        $stops = [];
        $currentDeg = 0.0;

        foreach ($segments as $segment) {
            if ($segment['count'] <= 0) {
                continue;
            }

            $sliceDeg = ($segment['count'] / $total) * 360.0;
            $nextDeg = min(360.0, $currentDeg + $sliceDeg);
            $stops[] = sprintf('%s %.2fdeg %.2fdeg', $segment['color'], $currentDeg, $nextDeg);
            $currentDeg = $nextDeg;
        }

        return 'background: conic-gradient('.implode(', ', $stops).');';
    }
}
