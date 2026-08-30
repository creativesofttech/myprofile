<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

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
    Route::post('/admin/experiences', [ExperienceController::class, 'store'])
        ->name('admin.experiences.store');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/admin/roles', DashboardController::class)
        ->middleware('role:admin')
        ->name('admin.roles');
});
