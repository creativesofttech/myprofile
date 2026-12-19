<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\User;
use App\Services\PageSeoStore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PublicPortfolioRoutesTest extends TestCase
{
    use RefreshDatabase;

    private string $tempSeoPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempSeoPath = storage_path('framework/testing/public-routes-seo-'.uniqid().'.json');
        $this->app->instance(PageSeoStore::class, new PageSeoStore($this->tempSeoPath));
    }

    protected function tearDown(): void
    {
        if (File::exists($this->tempSeoPath)) {
            File::delete($this->tempSeoPath);
        }

        parent::tearDown();
    }

    public function test_all_public_tab_routes_return_successful_responses_with_correct_page_context(): void
    {
        $routes = [
            ['route' => 'home', 'page' => 'about', 'title' => 'MD Rukhumuddin — Full Stack Developer & Tech Lead | Portfolio'],
            ['route' => 'experience', 'page' => 'experience', 'title' => 'Experience — MD Rukhumuddin | Full Stack Tech Lead'],
            ['route' => 'education', 'page' => 'education', 'title' => 'Education — MD Rukhumuddin | B.Tech CSE'],
            ['route' => 'projects', 'page' => 'projects', 'title' => 'Projects — MD Rukhumuddin | Web CRMs, APIs & SaaS Work'],
            ['route' => 'blog.index', 'page' => 'blog', 'title' => 'Blog — MD Rukhumuddin | Full Stack, Laravel & AI Insights'],
            ['route' => 'contact', 'page' => 'contact', 'title' => 'Contact — MD Rukhumuddin | Hire Full Stack Developer'],
        ];

        foreach ($routes as $entry) {
            $response = $this->get(route($entry['route']));

            $response->assertOk();
            $response->assertViewIs('welcome');
            $response->assertViewHas('pageTitle', $entry['title']);
            $response->assertViewHas('portfolioPayload', fn (array $payload): bool => $payload['currentPage'] === $entry['page']);
            $response->assertSee('<meta name="description"', false);
            $response->assertSee('<meta name="keywords"', false);
            $response->assertSee('<meta property="og:title"', false);
            $response->assertSee('<meta name="twitter:title"', false);

            if ($entry['page'] === 'blog') {
                $response->assertDontSee('images/og-default.jpg', false);
            } else {
                $response->assertSee('<meta property="og:image" content="'.asset('images/og-default.jpg').'"', false);
                $response->assertSee('<meta property="og:image:type" content="image/jpeg"', false);
                $response->assertSee('<meta property="og:image:width" content="1200"', false);
                $response->assertSee('<meta property="og:image:height" content="630"', false);
            }
        }
    }

    public function test_experience_route_returns_experiences_sorted_newest_first_without_ctc(): void
    {
        Experience::query()->create([
            'company_name' => 'Older Company',
            'city' => 'Hyderabad',
            'state' => 'Telangana',
            'worked_from_month' => 'March',
            'worked_from_year' => 2020,
            'worked_to_month' => 'December',
            'worked_to_year' => 2021,
            'is_present' => false,
            'designation' => 'Backend Developer',
            'roles_and_responsibilities' => '<p>Built APIs</p>',
            'ctc' => '10 LPA',
        ]);

        Experience::query()->create([
            'company_name' => 'Current Company',
            'city' => 'Hyderabad',
            'state' => 'Telangana',
            'worked_from_month' => 'January',
            'worked_from_year' => 2024,
            'worked_to_month' => null,
            'worked_to_year' => null,
            'is_present' => true,
            'designation' => 'Lead Full Stack Developer',
            'roles_and_responsibilities' => '<p>Led architecture</p>',
            'ctc' => '25 LPA',
        ]);

        $response = $this->get(route('experience'));

        $response->assertOk();
        $response->assertViewHas('portfolioPayload', function (array $payload): bool {
            $experiences = $payload['experiences'];

            return count($experiences) === 2
                && $experiences[0]['company_name'] === 'Current Company'
                && $experiences[0]['period'] === 'January 2024 - Present'
                && ! array_key_exists('ctc', $experiences[0])
                && $experiences[1]['company_name'] === 'Older Company'
                && $experiences[1]['period'] === 'March 2020 - December 2021';
        });
    }

    public function test_projects_route_includes_all_active_projects_and_excludes_inactive_ones(): void
    {
        Project::query()->create([
            'project_title' => 'Featured Active',
            'url' => 'https://featured.example.com',
            'client' => 'Client A',
            'featured_image_path' => 'projects/featured-images/a.webp',
            'tech_stack' => ['Laravel'],
            'is_active' => true,
            'featured' => true,
        ]);

        Project::query()->create([
            'project_title' => 'Standard Active',
            'url' => 'https://standard.example.com',
            'client' => 'Client B',
            'featured_image_path' => 'projects/featured-images/b.webp',
            'tech_stack' => ['Vue'],
            'is_active' => true,
            'featured' => false,
        ]);

        Project::query()->create([
            'project_title' => 'Hidden Inactive',
            'url' => 'https://hidden.example.com',
            'client' => 'Client C',
            'featured_image_path' => 'projects/featured-images/c.webp',
            'tech_stack' => ['PHP'],
            'is_active' => false,
            'featured' => true,
        ]);

        $response = $this->get(route('projects'));

        $response->assertOk();
        $response->assertViewHas('portfolioPayload', function (array $payload): bool {
            $titles = array_column($payload['projects'], 'title');

            return count($titles) === 2
                && in_array('Featured Active', $titles, true)
                && in_array('Standard Active', $titles, true)
                && ! in_array('Hidden Inactive', $titles, true);
        });
    }

    public function test_contact_route_includes_profile_contact_details(): void
    {
        $user = User::factory()->create();

        Profile::query()->create([
            'user_id' => $user->id,
            'first_name' => 'Rukhumuddin',
            'last_name' => 'Mohammed',
            'avatar_path' => 'avatars/profile-avatar.webp',
            'personal_email' => 'personal@example.com',
            'professional_email' => 'work@example.com',
            'phone_number' => '+91 90000 00000',
            'city' => 'Hyderabad',
            'state' => 'Telangana',
            'country' => 'INDIA',
            'github_account' => 'https://github.com/example',
        ]);

        $response = $this->get(route('contact'));

        $response->assertOk();
        $response->assertViewHas('portfolioPayload', function (array $payload): bool {
            return $payload['currentPage'] === 'contact'
                && $payload['profile']['full_name'] === 'Rukhumuddin Mohammed'
                && $payload['profile']['initial'] === 'R'
                && $payload['profile']['avatar_url'] === asset('storage/avatars/profile-avatar.webp')
                && $payload['profile']['personal_email'] === 'personal@example.com'
                && $payload['profile']['professional_email'] === 'work@example.com'
                && $payload['profile']['github_account'] === 'https://github.com/example';
        });
    }

    public function test_home_route_limits_featured_projects_to_four_and_recent_posts_to_three(): void
    {
        foreach (range(1, 6) as $index) {
            Project::query()->create([
                'project_title' => "Featured Project {$index}",
                'client' => "Client {$index}",
                'featured_image_path' => "projects/p{$index}.webp",
                'tech_stack' => ['Laravel'],
                'is_active' => true,
                'featured' => true,
            ]);
        }

        foreach (range(1, 5) as $index) {
            BlogPost::query()->create([
                'title' => "Published Article {$index}",
                'slug' => "published-article-{$index}",
                'intro' => "Summary {$index}",
                'content' => '<p>Body</p>',
                'status' => 'published',
                'published_at' => now()->subHours(10 - $index),
            ]);
        }

        BlogPost::query()->create([
            'title' => 'Draft Article',
            'slug' => 'draft-article',
            'intro' => 'Draft summary',
            'content' => '<p>Draft body</p>',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertViewHas('portfolioPayload', function (array $payload): bool {
            $postSlugs = array_column($payload['recentPosts'], 'slug');

            return count($payload['featuredProjects']) === 4
                && $postSlugs === ['published-article-5', 'published-article-4', 'published-article-3'];
        });
    }
}
