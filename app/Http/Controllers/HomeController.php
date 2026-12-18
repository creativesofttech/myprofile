<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Services\EducationStore;
use App\Services\ProfileAnalyticsService;
use App\Services\SkillsStore;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly EducationStore $educationStore,
        private readonly SkillsStore $skillsStore,
        private readonly ProfileAnalyticsService $analytics,
    ) {}

    public function about(Request $request): View
    {
        $featuredProjects = Project::query()
            ->where('is_active', true)
            ->where('featured', true)
            ->latest()
            ->get()
            ->map($this->formatProject(...))
            ->values()
            ->all();

        return $this->renderPage($request, 'about', 'Rukhumuddin Profile', [
            'featuredProjects' => $featuredProjects,
            'skillGroups' => $this->skillsStore->activeGrouped(),
        ]);
    }

    public function experience(Request $request): View
    {
        $experiences = Experience::sortChronologically(
            Experience::query()->where('is_active', true)->get()
        )
            ->map(fn (Experience $experience) => [
                'id' => $experience->id,
                'company_name' => $experience->company_name,
                'designation' => $experience->designation,
                'location' => $experience->formattedLocation(),
                'period' => $experience->formattedPeriod(),
                'is_present' => (bool) $experience->is_present,
                'roles_and_responsibilities' => $experience->roles_and_responsibilities
                    ? strip_tags(
                        $experience->roles_and_responsibilities,
                        '<p><br><ul><ol><li><strong><em><b><i><u><a>'
                    )
                    : null,
            ])
            ->all();

        return $this->renderPage($request, 'experience', 'Experience — Rukhumuddin Profile', [
            'experiences' => $experiences,
        ]);
    }

    public function education(Request $request): View
    {
        $education = array_map(fn (array $item): array => [
            'id' => $item['id'],
            'degree' => $item['degree'],
            'institution' => $item['institution'],
            'location' => $item['location'] ?? null,
            'period' => EducationStore::formatPeriod($item),
            'description' => $item['description'] ?? null,
        ], $this->educationStore->active());

        return $this->renderPage($request, 'education', 'Education — Rukhumuddin Profile', [
            'education' => $education,
        ]);
    }

    public function projects(Request $request): View
    {
        $projects = Project::query()
            ->where('is_active', true)
            ->latest()
            ->get()
            ->map($this->formatProject(...))
            ->values()
            ->all();

        return $this->renderPage($request, 'projects', 'Projects — Rukhumuddin Profile', [
            'projects' => $projects,
        ]);
    }

    public function contact(Request $request): View
    {
        return $this->renderPage($request, 'contact', 'Contact — Rukhumuddin Profile');
    }

    private function renderPage(Request $request, string $page, string $pageTitle, array $data = []): View
    {
        $profile = Profile::query()->first();

        $payload = array_merge([
            'currentPage' => $page,
            'profile' => $this->formatProfile($profile),
            'featuredSkills' => $this->skillsStore->featuredForSidebar(),
            'analyticsViewToken' => $this->analytics->recordView($request, $page),
            'skillGroups' => [],
            'featuredProjects' => [],
            'projects' => [],
            'experiences' => [],
            'education' => [],
        ], $data);

        return view('welcome', [
            'pageTitle' => $pageTitle,
            'portfolioPayload' => $payload,
            'featuredProjects' => $payload['featuredProjects'],
        ]);
    }

    private function formatProject(Project $project): array
    {
        return [
            'id' => $project->id,
            'title' => $project->project_title,
            'client' => $project->client,
            'url' => $project->url,
            'featured' => (bool) $project->featured,
            'featured_image_url' => $project->featured_image_path
                ? asset('storage/'.$project->featured_image_path)
                : null,
            'client_logo_url' => $project->client_logo_path
                ? asset('storage/'.$project->client_logo_path)
                : null,
            'tech_stack' => array_values((array) $project->tech_stack),
        ];
    }

    private function formatProfile(?Profile $profile): array
    {
        $locationParts = array_filter([
            $profile?->city,
            $profile?->state,
            $profile?->country ? ucwords(strtolower($profile->country)) : null,
        ]);

        $firstName = trim((string) ($profile?->first_name ?? ''));
        $lastName = trim((string) ($profile?->last_name ?? ''));
        $fullName = trim("{$firstName} {$lastName}") ?: 'MD Rukhumuddin';
        $initialSource = $firstName !== '' ? $firstName : $fullName;

        return [
            'first_name' => $firstName ?: 'MD',
            'last_name' => $lastName ?: 'Rukhumuddin',
            'full_name' => $fullName,
            'initial' => strtoupper(mb_substr($initialSource, 0, 1)),
            'avatar_url' => $profile?->avatar_path ? asset('storage/'.$profile->avatar_path) : null,
            'about_me' => $profile?->about_me ?: "I'm a passionate Full Stack Developer with a strong focus on building user-friendly web applications. I love turning ideas into real products that make a difference.",
            'experience' => $profile?->experience ?: '10+',
            'personal_email' => $profile?->personal_email ?: 'rukhumuddin.md@gmail.com',
            'professional_email' => $profile?->professional_email,
            'phone_number' => $profile?->phone_number ?: '+91 9989 686 498',
            'alternate_number' => $profile?->alternate_number,
            'location' => $locationParts !== [] ? implode(', ', $locationParts) : 'Hyderabad, Telangana, India',
            'github_account' => $profile?->github_account,
            'linkedin_profile' => $profile?->linkedin_profile,
            'instagram' => $profile?->instagram,
            'resume_url' => $profile?->resume_path ? asset('storage/'.$profile->resume_path) : null,
        ];
    }
}
