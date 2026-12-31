<?php

use App\Http\Controllers\AiCodeSnippetController;
use App\Http\Controllers\AiSocialPostController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\BlogTagController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageSeoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SkillsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'about'])->name('home');
Route::get('/experience', [HomeController::class, 'experience'])->name('experience');
Route::get('/education', [HomeController::class, 'education'])->name('education');
Route::get('/projects', [HomeController::class, 'projects'])->name('projects');
Route::get('/ai-studio', [HomeController::class, 'aiStudio'])->name('ai-studio');
Route::get('/blog', [HomeController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [HomeController::class, 'blogPost'])->name('blog.show');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');
Route::post('/analytics/duration', [AnalyticsController::class, 'recordDuration'])
    ->middleware('throttle:30,1')
    ->name('analytics.duration');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::get('/mr-admin-login', [AuthenticatedSessionController::class, 'create'])->name('mr-admin-login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)
        ->middleware('permission:view-dashboard')
        ->name('dashboard');

    Route::get('/admin/profile', [ProfileController::class, 'edit'])
        ->name('admin.profile.edit');
    Route::put('/admin/profile', [ProfileController::class, 'update'])
        ->name('admin.profile.update');
    Route::put('/admin/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('admin.profile.password.update');

    Route::get('/admin/projects', [ProjectController::class, 'index'])
        ->name('admin.projects.index');
    Route::get('/admin/projects/create', [ProjectController::class, 'create'])
        ->name('admin.projects.create');
    Route::get('/admin/projects/{project}/edit', [ProjectController::class, 'edit'])
        ->name('admin.projects.edit');
    Route::post('/admin/projects', [ProjectController::class, 'store'])
        ->name('admin.projects.store');
    Route::put('/admin/projects/{project}', [ProjectController::class, 'update'])
        ->name('admin.projects.update');

    Route::get('/admin/experiences', [ExperienceController::class, 'index'])
        ->name('admin.experiences.index');
    Route::get('/admin/experiences/create', [ExperienceController::class, 'create'])
        ->name('admin.experiences.create');
    Route::get('/admin/experiences/{experience}/edit', [ExperienceController::class, 'edit'])
        ->name('admin.experiences.edit');
    Route::post('/admin/experiences', [ExperienceController::class, 'store'])
        ->name('admin.experiences.store');
    Route::put('/admin/experiences/{experience}', [ExperienceController::class, 'update'])
        ->name('admin.experiences.update');
    Route::delete('/admin/experiences/{experience}', [ExperienceController::class, 'destroy'])
        ->name('admin.experiences.destroy');

    Route::get('/admin/education', [EducationController::class, 'index'])
        ->name('admin.education.index');
    Route::get('/admin/education/create', [EducationController::class, 'create'])
        ->name('admin.education.create');
    Route::get('/admin/education/{id}/edit', [EducationController::class, 'edit'])
        ->whereNumber('id')
        ->name('admin.education.edit');
    Route::post('/admin/education', [EducationController::class, 'store'])
        ->name('admin.education.store');
    Route::put('/admin/education/{id}', [EducationController::class, 'update'])
        ->whereNumber('id')
        ->name('admin.education.update');
    Route::delete('/admin/education/{id}', [EducationController::class, 'destroy'])
        ->whereNumber('id')
        ->name('admin.education.destroy');

    Route::get('/admin/skills', [SkillsController::class, 'index'])
        ->name('admin.skills.index');
    Route::get('/admin/skills/create', [SkillsController::class, 'create'])
        ->name('admin.skills.create');
    Route::get('/admin/skills/{id}/edit', [SkillsController::class, 'edit'])
        ->whereNumber('id')
        ->name('admin.skills.edit');
    Route::post('/admin/skills', [SkillsController::class, 'store'])
        ->name('admin.skills.store');
    Route::put('/admin/skills/{id}', [SkillsController::class, 'update'])
        ->whereNumber('id')
        ->name('admin.skills.update');
    Route::delete('/admin/skills/{id}', [SkillsController::class, 'destroy'])
        ->whereNumber('id')
        ->name('admin.skills.destroy');

    Route::get('/admin/messages', [ContactController::class, 'index'])
        ->name('admin.messages.index');
    Route::patch('/admin/messages/{contactMessage}/read', [ContactController::class, 'markRead'])
        ->name('admin.messages.read');
    Route::delete('/admin/messages/{contactMessage}', [ContactController::class, 'destroy'])
        ->name('admin.messages.destroy');

    Route::get('/admin/blog-posts', [BlogPostController::class, 'index'])
        ->name('admin.blog-posts.index');
    Route::get('/admin/blog-posts/create', [BlogPostController::class, 'create'])
        ->name('admin.blog-posts.create');
    Route::post('/admin/blog-posts', [BlogPostController::class, 'store'])
        ->name('admin.blog-posts.store');
    Route::get('/admin/blog-posts/{blogPost}/edit', [BlogPostController::class, 'edit'])
        ->name('admin.blog-posts.edit');
    Route::put('/admin/blog-posts/{blogPost}', [BlogPostController::class, 'update'])
        ->name('admin.blog-posts.update');
    Route::delete('/admin/blog-posts/{blogPost}', [BlogPostController::class, 'destroy'])
        ->name('admin.blog-posts.destroy');

    Route::get('/admin/blog-categories', [BlogCategoryController::class, 'index'])
        ->name('admin.blog-categories.index');
    Route::post('/admin/blog-categories', [BlogCategoryController::class, 'store'])
        ->name('admin.blog-categories.store');
    Route::put('/admin/blog-categories/{id}', [BlogCategoryController::class, 'update'])
        ->whereNumber('id')
        ->name('admin.blog-categories.update');
    Route::delete('/admin/blog-categories/{id}', [BlogCategoryController::class, 'destroy'])
        ->whereNumber('id')
        ->name('admin.blog-categories.destroy');

    Route::get('/admin/blog-tags', [BlogTagController::class, 'index'])
        ->name('admin.blog-tags.index');
    Route::post('/admin/blog-tags', [BlogTagController::class, 'store'])
        ->name('admin.blog-tags.store');
    Route::put('/admin/blog-tags/{id}', [BlogTagController::class, 'update'])
        ->whereNumber('id')
        ->name('admin.blog-tags.update');
    Route::delete('/admin/blog-tags/{id}', [BlogTagController::class, 'destroy'])
        ->whereNumber('id')
        ->name('admin.blog-tags.destroy');

    Route::get('/admin/ai-social-posts', [AiSocialPostController::class, 'index'])
        ->name('admin.ai-social-posts.index');
    Route::get('/admin/ai-social-posts/create', [AiSocialPostController::class, 'create'])
        ->name('admin.ai-social-posts.create');
    Route::post('/admin/ai-social-posts', [AiSocialPostController::class, 'store'])
        ->name('admin.ai-social-posts.store');
    Route::get('/admin/ai-social-posts/{aiSocialPost}/edit', [AiSocialPostController::class, 'edit'])
        ->name('admin.ai-social-posts.edit');
    Route::put('/admin/ai-social-posts/{aiSocialPost}', [AiSocialPostController::class, 'update'])
        ->name('admin.ai-social-posts.update');
    Route::delete('/admin/ai-social-posts/{aiSocialPost}', [AiSocialPostController::class, 'destroy'])
        ->name('admin.ai-social-posts.destroy');

    Route::get('/admin/ai-code-snippets', [AiCodeSnippetController::class, 'index'])
        ->name('admin.ai-code-snippets.index');
    Route::get('/admin/ai-code-snippets/create', [AiCodeSnippetController::class, 'create'])
        ->name('admin.ai-code-snippets.create');
    Route::post('/admin/ai-code-snippets', [AiCodeSnippetController::class, 'store'])
        ->name('admin.ai-code-snippets.store');
    Route::get('/admin/ai-code-snippets/{aiCodeSnippet}/edit', [AiCodeSnippetController::class, 'edit'])
        ->name('admin.ai-code-snippets.edit');
    Route::put('/admin/ai-code-snippets/{aiCodeSnippet}', [AiCodeSnippetController::class, 'update'])
        ->name('admin.ai-code-snippets.update');
    Route::delete('/admin/ai-code-snippets/{aiCodeSnippet}', [AiCodeSnippetController::class, 'destroy'])
        ->name('admin.ai-code-snippets.destroy');

    Route::get('/admin/seo', [PageSeoController::class, 'edit'])
        ->name('admin.seo.edit');
    Route::put('/admin/seo/{page}', [PageSeoController::class, 'update'])
        ->name('admin.seo.update');
    Route::delete('/admin/seo/{page}', [PageSeoController::class, 'reset'])
        ->name('admin.seo.reset');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/admin/roles', DashboardController::class)
        ->middleware('role:admin')
        ->name('admin.roles');
});
