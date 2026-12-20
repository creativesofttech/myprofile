<?php

namespace App\Http\Controllers;

use App\Services\WebpImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        private readonly WebpImageService $webpImageService,
    ) {}

    public function edit(Request $request): View
    {
        $profile = $request->user()->profile()->firstOrCreate([
            'user_id' => $request->user()->id,
        ], [
            'country' => 'INDIA',
        ]);

        return view('profile.edit', [
            'user' => $request->user(),
            'profile' => $profile,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = $request->user()->profile()->firstOrCreate([
            'user_id' => $request->user()->id,
        ], [
            'country' => 'INDIA',
        ]);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'title' => ['nullable', 'string', 'max:120'],
            'about_me' => ['required', 'string', 'max:5000'],
            'personal_email' => ['required', 'email', 'max:255'],
            'professional_email' => ['nullable', 'email', 'max:255'],
            'experience' => ['required', 'string', 'max:120'],
            'phone_number' => ['required', 'string', 'max:30'],
            'alternate_number' => ['nullable', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'country' => ['required', 'string', 'max:120'],
            'github_account' => ['required', 'url:http,https', 'max:255'],
            'linkedin_profile' => ['required', 'url:http,https', 'max:255'],
            'indeed_profile' => ['nullable', 'url:http,https', 'max:255'],
            'instagram' => ['nullable', 'url:http,https', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($profile->avatar_path) {
                Storage::disk('public')->delete($profile->avatar_path);
            }

            $validated['avatar_path'] = $this->webpImageService->store($request->file('avatar'), 'avatars');
        }

        if ($request->hasFile('resume')) {
            if ($profile->resume_path) {
                Storage::disk('public')->delete($profile->resume_path);
            }

            $validated['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }

        unset($validated['avatar']);
        unset($validated['resume']);

        $profile->update($validated);

        return redirect()
            ->route('admin.profile.edit')
            ->with('status', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('passwordUpdate', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('admin.profile.edit')
            ->with('status', 'Password updated successfully.');
    }
}
