<x-layouts.admin title="Add Experience" subtitle="Create a new company experience entry" current="experience" mobileCurrent="experience" :user="$user">
    @php
        $inputClass = 'h-[58px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.03)] outline-none transition placeholder:text-white/28 focus:border-[#5d66ff] focus:bg-white/[0.05]';
        $years = range((int) date('Y') + 1, 1995);
    @endphp

    <div class="space-y-6">
        <section class="rounded-[30px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.28)]">
            <div class="flex flex-col gap-4 border-b border-white/6 px-5 py-6 sm:px-7 sm:py-7">
                <div>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.experiences.index') }}" class="inline-flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white transition hover:bg-white/[0.08]">
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M15 6 9 12l6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <h2 class="text-[26px] font-semibold text-white">Add Experience</h2>
                    </div>
                    <p class="mt-2 text-[15px] text-white/58">Add company history, timeline details, role summary, and compensation information.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.experiences.store') }}" class="p-5 pb-8 pt-7 sm:p-7 sm:pb-10 sm:pt-8">
                @csrf

                <div class="space-y-6">
                    <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 pb-6 pt-6 sm:p-6 sm:pb-7 sm:pt-7">
                        <div class="mb-5">
                            <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Company Info</p>
                        </div>
                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="company_name" class="mb-2 block text-[14px] font-medium text-white/82">Company Name</label>
                                <input id="company_name" name="company_name" type="text" value="{{ old('company_name') }}" class="{{ $inputClass }}" />
                                @error('company_name')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="designation" class="mb-2 block text-[14px] font-medium text-white/82">Designation</label>
                                <input id="designation" name="designation" type="text" value="{{ old('designation') }}" class="{{ $inputClass }}" />
                                @error('designation')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="city" class="mb-2 block text-[14px] font-medium text-white/82">City</label>
                                <input id="city" name="city" type="text" value="{{ old('city') }}" class="{{ $inputClass }}" />
                                @error('city')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="state" class="mb-2 block text-[14px] font-medium text-white/82">State</label>
                                <input id="state" name="state" type="text" value="{{ old('state') }}" class="{{ $inputClass }}" />
                                @error('state')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 pb-6 pt-6 sm:p-6 sm:pb-7 sm:pt-7">
                        <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Work Timeline</p>
                                <p class="mt-2 text-[14px] text-white/55">Choose start month/year and end month/year, or mark the role as present.</p>
                            </div>
                            <label for="is_present_toggle" class="inline-flex cursor-pointer items-center gap-4">
                                <input type="hidden" name="is_present" value="0">
                                <input id="is_present_toggle" type="checkbox" name="is_present" value="1" class="sr-only" {{ old('is_present') ? 'checked' : '' }}>
                                <span id="is-present-toggle-track" class="relative inline-flex h-[34px] w-[72px] shrink-0 rounded-full border border-white/10 bg-[#3a4053] transition duration-200">
                                    <span id="is-present-toggle-knob" class="absolute left-[4px] top-1/2 h-[26px] w-[26px] -translate-y-1/2 rounded-full bg-white shadow-[0_8px_18px_rgba(0,0,0,0.22)] transition-all duration-200"></span>
                                </span>
                                <span class="min-w-[56px] text-[11px] font-semibold uppercase tracking-[0.16em] text-white/82" id="is-present-toggle-label">
                                    {{ old('is_present') ? 'PRESENT' : 'ENDED' }}
                                </span>
                            </label>
                        </div>

                        <div class="grid gap-5 md:grid-cols-2">
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="worked_from_month" class="mb-2 block text-[14px] font-medium text-white/82">Worked From Month</label>
                                    <div class="relative">
                                        <select id="worked_from_month" name="worked_from_month" data-custom-select class="h-[58px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white">
                                            @foreach ($months as $month)
                                                <option value="{{ $month }}" @selected(old('worked_from_month', 'January') === $month)>{{ $month }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('worked_from_month')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="worked_from_year" class="mb-2 block text-[14px] font-medium text-white/82">Worked From Year</label>
                                    <div class="relative">
                                        <select id="worked_from_year" name="worked_from_year" data-custom-select class="h-[58px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white">
                                            @foreach ($years as $year)
                                                <option value="{{ $year }}" @selected((string) old('worked_from_year', (string) date('Y')) === (string) $year)>{{ $year }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('worked_from_year')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div id="worked-to-group" class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="worked_to_month" class="mb-2 block text-[14px] font-medium text-white/82">Worked To Month</label>
                                    <div class="relative">
                                        <select id="worked_to_month" name="worked_to_month" data-custom-select class="h-[58px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white">
                                            <option value="">Select Month</option>
                                            @foreach ($months as $month)
                                                <option value="{{ $month }}" @selected(old('worked_to_month') === $month)>{{ $month }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('worked_to_month')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="worked_to_year" class="mb-2 block text-[14px] font-medium text-white/82">Worked To Year</label>
                                    <div class="relative">
                                        <select id="worked_to_year" name="worked_to_year" data-custom-select class="h-[58px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white">
                                            <option value="">Select Year</option>
                                            @foreach ($years as $year)
                                                <option value="{{ $year }}" @selected((string) old('worked_to_year') === (string) $year)>{{ $year }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('worked_to_year')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 pb-6 pt-6 sm:p-6 sm:pb-7 sm:pt-7">
                        <div class="mb-5">
                            <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Role Details</p>
                        </div>
                        <div class="grid gap-5">
                            <div>
                                <label for="roles_and_responsibilities" class="mb-2 block text-[14px] font-medium text-white/82">Roles and Responsibilities</label>
                                <div
                                    data-rich-text-root
                                    data-input-name="roles_and_responsibilities"
                                    data-placeholder="Describe responsibilities, achievements, team ownership, tools used, and outcomes..."
                                    data-initial-content="{{ e(old('roles_and_responsibilities')) }}"
                                ></div>
                                @error('roles_and_responsibilities')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>
                            <div class="max-w-[420px]">
                                <label for="ctc" class="mb-2 block text-[14px] font-medium text-white/82">CTC</label>
                                <input id="ctc" name="ctc" type="text" value="{{ old('ctc') }}" placeholder="e.g. 12 LPA" class="{{ $inputClass }}" />
                                @error('ctc')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex h-[56px] items-center justify-center rounded-[18px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-8 text-[15px] font-medium text-white shadow-[0_18px_30px_rgba(90,86,255,0.22)] transition hover:brightness-110">
                            Save Experience
                        </button>
                    </div>
                </div>
            </form>
        </section>
    </div>

    <script>
        (() => {
            const presentToggle = document.getElementById('is_present_toggle');
            const presentLabel = document.getElementById('is-present-toggle-label');
            const presentTrack = document.getElementById('is-present-toggle-track');
            const presentKnob = document.getElementById('is-present-toggle-knob');
            const workedToGroup = document.getElementById('worked-to-group');

            const refreshPresentState = () => {
                if (!presentToggle || !presentLabel || !presentTrack || !presentKnob || !workedToGroup) {
                    return;
                }

                presentLabel.textContent = presentToggle.checked ? 'PRESENT' : 'ENDED';
                presentTrack.classList.toggle('bg-[#5b4ef8]', presentToggle.checked);
                presentTrack.classList.toggle('bg-[#3a4053]', !presentToggle.checked);
                presentKnob.classList.toggle('left-[42px]', presentToggle.checked);
                presentKnob.classList.toggle('left-[4px]', !presentToggle.checked);
                workedToGroup.classList.toggle('opacity-45', presentToggle.checked);

                workedToGroup.querySelectorAll('select').forEach((select) => {
                    select.disabled = presentToggle.checked;
                });
            };

            presentToggle?.addEventListener('change', refreshPresentState);
            refreshPresentState();
        })();
    </script>
</x-layouts.admin>
