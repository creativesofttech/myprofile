@php
    $inputClass = 'h-[58px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.03)] outline-none transition placeholder:text-white/28 focus:border-[#5d66ff] focus:bg-white/[0.05]';
    $years = range((int) date('Y') + 1, 1980);
    $isActive = (bool) old('is_active', $education['is_active'] ?? true);
@endphp

<form method="POST" action="{{ $action }}" class="p-5 pb-8 pt-7 sm:p-7 sm:pb-10 sm:pt-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="space-y-6">
        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 pb-6 pt-6 sm:p-6 sm:pb-7 sm:pt-7">
            <div class="mb-5">
                <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Education Details</p>
            </div>
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="degree" class="mb-2 block text-[14px] font-medium text-white/82">Degree / Course</label>
                    <input id="degree" name="degree" type="text" value="{{ old('degree', $education['degree'] ?? '') }}" placeholder="e.g. Bachelor of Technology" class="{{ $inputClass }}" />
                    @error('degree')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="institution" class="mb-2 block text-[14px] font-medium text-white/82">Institution</label>
                    <input id="institution" name="institution" type="text" value="{{ old('institution', $education['institution'] ?? '') }}" placeholder="e.g. JBIET" class="{{ $inputClass }}" />
                    @error('institution')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="location" class="mb-2 block text-[14px] font-medium text-white/82">Location <span class="text-white/35">(Optional)</span></label>
                    <input id="location" name="location" type="text" value="{{ old('location', $education['location'] ?? '') }}" placeholder="e.g. Hyderabad, Telangana" class="{{ $inputClass }}" />
                    @error('location')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="start_year" class="mb-2 block text-[14px] font-medium text-white/82">Start Year <span class="text-white/35">(Optional)</span></label>
                        <div class="relative">
                            <select id="start_year" name="start_year" data-custom-select class="h-[58px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white">
                                <option value="">N/A</option>
                                @foreach ($years as $year)
                                    <option value="{{ $year }}" @selected((string) old('start_year', (string) ($education['start_year'] ?? '')) === (string) $year)>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('start_year')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="end_year" class="mb-2 block text-[14px] font-medium text-white/82">End Year <span class="text-white/35">(Optional)</span></label>
                        <div class="relative">
                            <select id="end_year" name="end_year" data-custom-select class="h-[58px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white">
                                <option value="">Present / N/A</option>
                                @foreach ($years as $year)
                                    <option value="{{ $year }}" @selected((string) old('end_year', (string) ($education['end_year'] ?? '')) === (string) $year)>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('end_year')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label for="description" class="mb-2 block text-[14px] font-medium text-white/82">Notes / Highlights <span class="text-white/35">(Optional)</span></label>
                    <textarea id="description" name="description" rows="4" placeholder="Specialization, stream, honors, or key coursework..." class="w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] p-4 text-[15px] text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.03)] outline-none transition placeholder:text-white/28 focus:border-[#5d66ff] focus:bg-white/[0.05]">{{ old('description', $education['description'] ?? '') }}</textarea>
                    @error('description')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 sm:p-6">
            <x-admin.switch-toggle
                id="is_active_toggle"
                name="is_active"
                title="Public Visibility"
                description="Show this education entry on the public portfolio education page."
                :checked="$isActive"
            />
        </div>

        <div class="flex justify-end">
            <button type="submit" class="inline-flex h-[56px] items-center justify-center rounded-[18px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-8 text-[15px] font-medium text-white shadow-[0_18px_30px_rgba(90,86,255,0.22)] transition hover:brightness-110">
                {{ $submitLabel }}
            </button>
        </div>
    </div>
</form>
