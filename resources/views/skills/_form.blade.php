@php
    $inputClass = 'h-[58px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.03)] outline-none transition placeholder:text-white/28 focus:border-[#5d66ff] focus:bg-white/[0.05]';
    $isFeatured = (bool) old('is_featured', $skill['is_featured'] ?? false);
    $isActive = (bool) old('is_active', $skill['is_active'] ?? true);
@endphp

<form method="POST" action="{{ $action }}" class="p-5 pb-8 pt-7 sm:p-7 sm:pb-10 sm:pt-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="space-y-6">
        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 pb-6 pt-6 sm:p-6 sm:pb-7 sm:pt-7">
            <div class="mb-5">
                <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Skill Details</p>
            </div>
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-[14px] font-medium text-white/82">Skill Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $skill['name'] ?? '') }}" placeholder="e.g. Laravel, Vue.js, MySQL, AI Integrations" class="{{ $inputClass }}" />
                    @error('name')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="category" class="mb-2 block text-[14px] font-medium text-white/82">Category</label>
                    <div class="relative">
                        <select id="category" name="category" data-custom-select class="h-[58px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white">
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}" @selected(old('category', $skill['category'] ?? 'frontend') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('category')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="proficiency" class="mb-2 block text-[14px] font-medium text-white/82">Proficiency % <span class="text-white/35">(Optional, 0–100)</span></label>
                    <input id="proficiency" name="proficiency" type="number" min="0" max="100" value="{{ old('proficiency', $skill['proficiency'] ?? '') }}" placeholder="e.g. 90" class="{{ $inputClass }}" />
                    @error('proficiency')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="sort_order" class="mb-2 block text-[14px] font-medium text-white/82">Sort Order <span class="text-white/35">(Optional)</span></label>
                    <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $skill['sort_order'] ?? 0) }}" class="{{ $inputClass }}" />
                    @error('sort_order')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="space-y-5 rounded-[26px] border border-white/6 bg-white/[0.03] p-5 sm:p-6">
            <x-admin.switch-toggle
                id="is_featured_toggle"
                name="is_featured"
                title="Show in Sidebar Skills Overview"
                description="Highlight this skill with a proficiency bar in the dark profile sidebar."
                :checked="$isFeatured"
            />
            <div class="border-t border-white/6 pt-5">
                <x-admin.switch-toggle
                    id="is_active_toggle"
                    name="is_active"
                    title="Public Visibility"
                    description="Show this skill in your Technical Expertise section on the public profile."
                    :checked="$isActive"
                />
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="inline-flex h-[56px] items-center justify-center rounded-[18px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-8 text-[15px] font-medium text-white shadow-[0_18px_30px_rgba(90,86,255,0.22)] transition hover:brightness-110">
                {{ $submitLabel }}
            </button>
        </div>
    </div>
</form>
