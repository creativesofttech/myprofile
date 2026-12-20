<x-layouts.admin title="Profile" subtitle="Manage your public profile details" current="profile" mobileCurrent="about" :user="$user">
    @php
        $avatarUrl = $profile->avatar_path ? asset('storage/' . $profile->avatar_path) : null;
        $inputClass = 'h-[58px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.03)] outline-none transition placeholder:text-white/28 focus:border-[#5d66ff] focus:bg-white/[0.05]';
        $textareaClass = 'w-full rounded-[20px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 py-4 text-[15px] leading-[1.7] text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.03)] outline-none transition placeholder:text-white/28 focus:border-[#5d66ff] focus:bg-white/[0.05]';
    @endphp

    <div class="space-y-6">
        <section class="rounded-[30px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.28)]">
            <div class="flex flex-col gap-5 border-b border-white/6 px-5 py-5 sm:px-7 sm:py-6 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <h2 class="text-[26px] font-semibold text-white">Profile Details</h2>
                    <p class="mt-2 text-[15px] text-white/58">Update the information used across your portfolio, public profile, and resume presentation.</p>
                </div>
                @if (session('status'))
                    <div class="inline-flex rounded-full border border-[#2b8f52]/40 bg-[#173922] px-4 py-2 text-[14px] text-[#79df99]">
                        {{ session('status') }}
                    </div>
                @endif
            </div>

            <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="p-5 sm:p-7">
                @csrf
                @method('PUT')

                <div class="grid gap-6 xl:grid-cols-[320px_minmax(0,1fr)]">
                    <aside class="space-y-6">
                        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5">
                            <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Avatar</p>
                            <div class="mt-5 flex justify-center">
                                <div class="rounded-full bg-[linear-gradient(135deg,#4d55d8_0%,#6e74ff_100%)] p-[6px] shadow-[0_18px_40px_rgba(90,93,255,0.18)]">
                                    <div class="flex h-[160px] w-[160px] items-center justify-center overflow-hidden rounded-full bg-[#121a31] text-[54px] font-semibold text-white" id="avatar-preview-shell">
                                        <img
                                            id="avatar-preview-image"
                                            src="{{ $avatarUrl ?? '' }}"
                                            alt="Avatar preview"
                                            class="{{ $avatarUrl ? '' : 'hidden' }} h-full w-full object-cover"
                                        >
                                        <span id="avatar-preview-fallback" class="{{ $avatarUrl ? 'hidden' : '' }}">
                                            {{ strtoupper(substr(old('first_name', $profile->first_name ?? $user->name), 0, 1)) ?: 'R' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-5">
                                <label for="avatar" class="mb-2 block text-[14px] font-medium text-white/82">Profile Avatar</label>
                                <input id="avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="block w-full rounded-[18px] border border-white/8 bg-white/[0.03] px-4 py-3 text-[14px] text-white file:mr-4 file:rounded-full file:border-0 file:bg-[#5c54ff] file:px-4 file:py-2 file:text-[13px] file:font-medium file:text-white" />
                                <p class="mt-3 text-[13px] leading-[1.6] text-white/45">Use a square image for the best circular crop. JPG, PNG, or WEBP up to 5MB.</p>
                                @error('avatar')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="text-[18px] font-semibold text-white">Resume</h3>
                                    <p class="mt-2 text-[14px] leading-[1.6] text-white/55">Upload PDF, DOC, or DOCX up to 5MB.</p>
                                </div>
                                @if ($profile->resume_path)
                                    <a href="{{ asset('storage/' . $profile->resume_path) }}" target="_blank" class="text-[14px] text-[#7a72ff] underline-offset-4 hover:underline">View</a>
                                @endif
                            </div>
                            <div class="mt-5">
                                <input id="resume" name="resume" type="file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" class="block w-full rounded-[18px] border border-white/8 bg-white/[0.03] px-4 py-3 text-[14px] text-white file:mr-4 file:rounded-full file:border-0 file:bg-[#5c54ff] file:px-4 file:py-2 file:text-[13px] file:font-medium file:text-white" />
                                @error('resume')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5">
                            <h3 class="text-[18px] font-semibold text-white">Security</h3>
                            <p class="mt-2 text-[14px] leading-[1.6] text-white/55">Update your admin login password.</p>
                            <button
                                type="button"
                                id="open-password-modal"
                                class="mt-5 inline-flex h-[48px] w-full items-center justify-center gap-2.5 rounded-[16px] border border-white/10 bg-white/[0.05] px-5 text-[14px] font-medium text-white transition hover:border-[#5d66ff] hover:bg-[#5c54ff]/18"
                            >
                                <svg viewBox="0 0 24 24" class="h-4.5 w-4.5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <rect x="5" y="10" width="14" height="10" rx="2.5" stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M8 10V8a4 4 0 1 1 8 0v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                                <span>Change Password</span>
                            </button>
                        </div>
                    </aside>

                    <div class="space-y-6">
                        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 sm:p-6">
                            <div class="mb-5">
                                <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Basic Info</p>
                            </div>
                            <div class="grid gap-5 md:grid-cols-2">
                                <div>
                                    <label for="first_name" class="mb-2 block text-[14px] font-medium text-white/82">First Name</label>
                                    <input id="first_name" name="first_name" type="text" value="{{ old('first_name', $profile->first_name) }}" class="{{ $inputClass }}" />
                                    @error('first_name')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="last_name" class="mb-2 block text-[14px] font-medium text-white/82">Last Name</label>
                                    <input id="last_name" name="last_name" type="text" value="{{ old('last_name', $profile->last_name) }}" class="{{ $inputClass }}" />
                                    @error('last_name')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label for="title" class="mb-2 block text-[14px] font-medium text-white/82">Title / Role</label>
                                    <input id="title" name="title" type="text" value="{{ old('title', $profile->title ?? 'Full Stack Developer') }}" placeholder="Full Stack Developer" class="{{ $inputClass }}" />
                                    @error('title')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label for="about_me" class="mb-2 block text-[14px] font-medium text-white/82">About Me</label>
                                    <textarea id="about_me" name="about_me" rows="7" class="{{ $textareaClass }}">{{ old('about_me', $profile->about_me) }}</textarea>
                                    @error('about_me')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 sm:p-6">
                            <div class="mb-5">
                                <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Contact</p>
                            </div>
                            <div class="grid gap-5 md:grid-cols-2">
                                <div>
                                    <label for="personal_email" class="mb-2 block text-[14px] font-medium text-white/82">Personal Email</label>
                                    <input id="personal_email" name="personal_email" type="email" value="{{ old('personal_email', $profile->personal_email) }}" class="{{ $inputClass }}" />
                                    @error('personal_email')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="professional_email" class="mb-2 block text-[14px] font-medium text-white/82">Professional Email <span class="text-white/35">(Optional)</span></label>
                                    <input id="professional_email" name="professional_email" type="email" value="{{ old('professional_email', $profile->professional_email) }}" class="{{ $inputClass }}" />
                                    @error('professional_email')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="phone_number" class="mb-2 block text-[14px] font-medium text-white/82">Phone Number</label>
                                    <input id="phone_number" name="phone_number" type="text" value="{{ old('phone_number', $profile->phone_number) }}" class="{{ $inputClass }}" />
                                    @error('phone_number')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="alternate_number" class="mb-2 block text-[14px] font-medium text-white/82">Alternate Number <span class="text-white/35">(Optional)</span></label>
                                    <input id="alternate_number" name="alternate_number" type="text" value="{{ old('alternate_number', $profile->alternate_number) }}" class="{{ $inputClass }}" />
                                    @error('alternate_number')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 sm:p-6">
                            <div class="mb-5">
                                <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Professional</p>
                            </div>
                            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                                <div>
                                    <label for="experience" class="mb-2 block text-[14px] font-medium text-white/82">Experience</label>
                                    <input id="experience" name="experience" type="text" value="{{ old('experience', $profile->experience) }}" placeholder="e.g. 5+ Years" class="{{ $inputClass }}" />
                                    @error('experience')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="city" class="mb-2 block text-[14px] font-medium text-white/82">City</label>
                                    <input id="city" name="city" type="text" value="{{ old('city', $profile->city) }}" class="{{ $inputClass }}" />
                                    @error('city')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="state" class="mb-2 block text-[14px] font-medium text-white/82">State</label>
                                    <input id="state" name="state" type="text" value="{{ old('state', $profile->state) }}" class="{{ $inputClass }}" />
                                    @error('state')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div class="md:col-span-2 xl:col-span-1">
                                    <label for="country" class="mb-2 block text-[14px] font-medium text-white/82">Country</label>
                                    <input id="country" name="country" type="text" value="{{ old('country', $profile->country ?? 'INDIA') }}" class="{{ $inputClass }} uppercase tracking-[0.08em]" />
                                    @error('country')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 sm:p-6">
                            <div class="mb-5">
                                <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Social Links</p>
                            </div>
                            <div class="grid gap-5 md:grid-cols-2">
                                <div>
                                    <label for="github_account" class="mb-2 block text-[14px] font-medium text-white/82">Github Account</label>
                                    <input id="github_account" name="github_account" type="url" value="{{ old('github_account', $profile->github_account) }}" class="{{ $inputClass }}" />
                                    @error('github_account')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="linkedin_profile" class="mb-2 block text-[14px] font-medium text-white/82">Linkedin Profile</label>
                                    <input id="linkedin_profile" name="linkedin_profile" type="url" value="{{ old('linkedin_profile', $profile->linkedin_profile) }}" class="{{ $inputClass }}" />
                                    @error('linkedin_profile')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="indeed_profile" class="mb-2 block text-[14px] font-medium text-white/82">Indeed Profile</label>
                                    <input id="indeed_profile" name="indeed_profile" type="url" value="{{ old('indeed_profile', $profile->indeed_profile) }}" class="{{ $inputClass }}" />
                                    @error('indeed_profile')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="instagram" class="mb-2 block text-[14px] font-medium text-white/82">Instagram</label>
                                    <input id="instagram" name="instagram" type="url" value="{{ old('instagram', $profile->instagram) }}" class="{{ $inputClass }}" />
                                    @error('instagram')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="inline-flex h-[56px] items-center justify-center rounded-[18px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-8 text-[15px] font-medium text-white shadow-[0_18px_30px_rgba(90,86,255,0.22)] transition hover:brightness-110">
                                Save Profile
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>

    <div
        id="password-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="password-modal-title"
        class="{{ $errors->passwordUpdate->any() ? 'flex' : 'hidden' }} fixed inset-0 z-50 items-center justify-center p-4"
    >
        <div id="password-modal-backdrop" class="fixed inset-0 bg-[#060b18]/75 backdrop-blur-xs"></div>

        <div class="relative z-10 w-full max-w-[480px] rounded-[26px] border border-white/10 bg-[#141c31] p-6 shadow-[0_28px_70px_rgba(2,8,22,0.55)] sm:p-7">
            <div class="flex items-start justify-between gap-4 border-b border-white/6 pb-4">
                <div>
                    <h3 id="password-modal-title" class="text-[20px] font-semibold text-white">Change Password</h3>
                    <p class="mt-1 text-[14px] text-white/58">Enter your current password and choose a new one.</p>
                </div>
                <button
                    type="button"
                    id="close-password-modal"
                    aria-label="Close modal"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/75 transition hover:bg-white/[0.08] hover:text-white"
                >
                    <svg viewBox="0 0 24 24" class="h-4.5 w-4.5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M18 6 6 18M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.profile.password.update') }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="mb-2 block text-[14px] font-medium text-white/82">Current Password</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="{{ $inputClass }}" />
                    @error('current_password', 'passwordUpdate')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="new_password" class="mb-2 block text-[14px] font-medium text-white/82">New Password</label>
                    <input id="new_password" name="password" type="password" required autocomplete="new-password" class="{{ $inputClass }}" />
                    @error('password', 'passwordUpdate')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-[14px] font-medium text-white/82">Confirm New Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="{{ $inputClass }}" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button
                        type="button"
                        id="cancel-password-modal"
                        class="inline-flex h-[48px] items-center justify-center rounded-[14px] border border-white/10 bg-white/[0.04] px-5 text-[14px] font-medium text-white/80 transition hover:bg-white/[0.08]"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="inline-flex h-[48px] items-center justify-center rounded-[14px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-6 text-[14px] font-medium text-white shadow-[0_14px_24px_rgba(90,86,255,0.25)] transition hover:brightness-110"
                    >
                        Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const input = document.getElementById('avatar');
            const image = document.getElementById('avatar-preview-image');
            const fallback = document.getElementById('avatar-preview-fallback');

            if (input && image && fallback) {
                image.addEventListener('error', () => {
                    image.classList.add('hidden');
                    fallback.classList.remove('hidden');
                });

                input.addEventListener('change', (event) => {
                    const [file] = event.target.files || [];

                    if (!file) return;

                    const objectUrl = URL.createObjectURL(file);
                    image.src = objectUrl;
                    image.classList.remove('hidden');
                    fallback.classList.add('hidden');
                });
            }

            const modal = document.getElementById('password-modal');
            const openBtn = document.getElementById('open-password-modal');
            const closeBtn = document.getElementById('close-password-modal');
            const cancelBtn = document.getElementById('cancel-password-modal');
            const backdrop = document.getElementById('password-modal-backdrop');
            const currentPasswordInput = document.getElementById('current_password');

            const openModal = () => {
                if (!modal) return;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                currentPasswordInput?.focus();
            };

            const closeModal = () => {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            openBtn?.addEventListener('click', openModal);
            closeBtn?.addEventListener('click', closeModal);
            cancelBtn?.addEventListener('click', closeModal);
            backdrop?.addEventListener('click', closeModal);

            window.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        })();
    </script>
</x-layouts.admin>
