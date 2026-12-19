@php
    $pageInfo = $pages[$selectedPage];
    $metaTitleValue = old('meta_title', ! empty($stored['meta_title']) ? $stored['meta_title'] : $defaults['title']);
    $metaDescriptionValue = old('meta_description', ! empty($stored['meta_description']) ? $stored['meta_description'] : $defaults['description']);
    $metaKeywordsValue = old('meta_keywords', ! empty($stored['meta_keywords']) ? $stored['meta_keywords'] : $defaults['keywords']);
    $ogImageSource = old('og_image_source', $stored['og_image_source'] ?? 'default');
    $twitterUseOg = (bool) old('twitter_use_og', $stored['twitter_use_og'] ?? true);
    $twitterImageSource = old('twitter_image_source', $stored['twitter_image_source'] ?? 'og');

    $currentOgUrl = ! empty($stored['og_image']) ? asset('storage/'.$stored['og_image']) : null;
    $currentTwUrl = ! empty($stored['twitter_image']) ? asset('storage/'.$stored['twitter_image']) : null;
    $isCustomized = ! empty($stored);
@endphp

<x-layouts.admin title="SEO Settings" subtitle="Manage meta titles, descriptions, keywords, and social sharing previews per page" current="settings" mobileCurrent="about" :user="$user">
    <div class="space-y-6">
        <section class="rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] p-5 shadow-[0_24px_50px_rgba(2,8,22,0.24)] sm:p-7">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="text-[24px] font-semibold text-white">Public Pages SEO</h2>
                        <span class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-[12px] text-white/70">
                            Stored in JSON (no DB)
                        </span>
                    </div>
                    <p class="mt-1.5 text-[14px] text-white/58">Select a page to customize its search &amp; social metadata. Blank fields inherit dynamic profile defaults automatically.</p>
                </div>

                @if (session('status'))
                    <div class="inline-flex rounded-full border border-[#2b8f52]/40 bg-[#173922] px-4 py-2 text-[14px] text-[#79df99]">
                        {{ session('status') }}
                    </div>
                @endif
            </div>

            <div class="mt-5 flex flex-wrap gap-2.5 border-t border-white/6 pt-5">
                @foreach ($pages as $key => $info)
                    @php($active = $key === $selectedPage)
                    @php($customized = ! empty($allStored[$key]))
                    <a
                        href="{{ route('admin.seo.edit', ['page' => $key]) }}"
                        class="{{ $active ? 'bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] text-white shadow-[0_12px_24px_rgba(85,79,255,0.22)]' : 'border border-white/10 bg-white/[0.04] text-white/78 hover:bg-white/[0.08]' }} inline-flex items-center gap-2 rounded-[14px] px-4 py-2.5 text-[13px] font-medium transition"
                    >
                        <span>{{ $info['label'] }}</span>
                        @if ($customized)
                            <span class="{{ $active ? 'bg-white/25 text-white' : 'bg-[#5d66ff]/20 text-[#9da4ff]' }} rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide">
                                Custom
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>

        @if ($errors->any())
            <div class="rounded-[18px] border border-[#ff8a8a]/35 bg-[#3b2228] px-5 py-4 text-[14px] text-[#ffb1b1]">
                Please fix the highlighted fields below before saving.
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('admin.seo.update', $selectedPage) }}"
            enctype="multipart/form-data"
            class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_360px]"
        >
            @csrf
            @method('PUT')

            <div class="min-w-0 space-y-6">
                <section class="rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] p-5 shadow-[0_24px_50px_rgba(2,8,22,0.24)] sm:p-7">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/6 pb-4">
                        <div>
                            <h3 class="text-[19px] font-semibold text-white">{{ $pageInfo['label'] }}</h3>
                            <p class="mt-0.5 text-[13px] text-white/55">Route: <span class="font-mono text-[#8e95ff]">{{ $pageInfo['path'] }}</span></p>
                        </div>
                        <a href="{{ url($pageInfo['path']) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.04] px-3.5 py-1.5 text-[12px] font-medium text-white/85 transition hover:bg-white/[0.09]">
                            <span>Open Page</span>
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M14 4h6v6M10 14 20 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>

                    <div class="mt-6 space-y-7">
                        <fieldset class="space-y-4">
                            <legend class="text-[13px] font-semibold uppercase tracking-[0.16em] text-[#8e95ff]">Search Engine</legend>

                            <div>
                                <label for="page-meta-title" class="mb-2 block text-[14px] font-medium text-white/85">Meta Title</label>
                                <input
                                    id="page-meta-title"
                                    name="meta_title"
                                    type="text"
                                    maxlength="255"
                                    value="{{ $metaTitleValue }}"
                                    placeholder="{{ $defaults['title'] }}"
                                    data-char-count-target="page-meta-title-count"
                                    class="h-[48px] w-full rounded-[14px] border border-white/8 bg-white/[0.04] px-4 text-[14px] text-white outline-none transition placeholder:text-white/32 focus:border-[#5d66ff]"
                                >
                                <p class="mt-1 text-[12px] text-white/48"><span id="page-meta-title-count">{{ strlen((string) $metaTitleValue) }}</span>/60 recommended</p>
                                @error('meta_title')
                                    <p class="mt-1 text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="page-meta-description" class="mb-2 block text-[14px] font-medium text-white/85">Meta Description</label>
                                <textarea
                                    id="page-meta-description"
                                    name="meta_description"
                                    rows="3"
                                    maxlength="1000"
                                    placeholder="{{ $defaults['description'] }}"
                                    data-char-count-target="page-meta-desc-count"
                                    class="w-full rounded-[14px] border border-white/8 bg-white/[0.04] p-3.5 text-[14px] text-white outline-none transition placeholder:text-white/32 focus:border-[#5d66ff]"
                                >{{ $metaDescriptionValue }}</textarea>
                                <p class="mt-1 text-[12px] text-white/48"><span id="page-meta-desc-count">{{ strlen((string) $metaDescriptionValue) }}</span>/160 recommended</p>
                                @error('meta_description')
                                    <p class="mt-1 text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="page-meta-keywords" class="mb-2 block text-[14px] font-medium text-white/85">Meta Keywords</label>
                                <textarea
                                    id="page-meta-keywords"
                                    name="meta_keywords"
                                    rows="2"
                                    maxlength="1000"
                                    placeholder="{{ $defaults['keywords'] }}"
                                    class="w-full rounded-[14px] border border-white/8 bg-white/[0.04] p-3.5 text-[14px] text-white outline-none transition placeholder:text-white/32 focus:border-[#5d66ff]"
                                >{{ $metaKeywordsValue }}</textarea>
                                <p class="mt-1 text-[12px] text-white/48">Comma-separated keywords. Leave blank to keep default keywords.</p>
                            </div>
                        </fieldset>

                        <fieldset class="space-y-4 border-t border-white/6 pt-6">
                            <legend class="text-[13px] font-semibold uppercase tracking-[0.16em] text-[#8e95ff]">Open Graph (WhatsApp, Facebook, LinkedIn)</legend>

                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <label for="page-og-title" class="mb-2 block text-[14px] font-medium text-white/85">OG Title</label>
                                    <input
                                        id="page-og-title"
                                        name="og_title"
                                        type="text"
                                        maxlength="255"
                                        value="{{ old('og_title', $stored['og_title'] ?? '') }}"
                                        placeholder="Defaults to Meta Title"
                                        class="h-[58px] w-full rounded-[18px] border border-white/8 bg-white/[0.04] px-4 text-[14px] text-white outline-none transition placeholder:text-white/32 focus:border-[#5d66ff]"
                                    >
                                </div>

                                <div>
                                    <label for="page-og-image-source" class="mb-2 block text-[14px] font-medium text-white/85">OG Image Source</label>
                                    <select
                                        id="page-og-image-source"
                                        name="og_image_source"
                                        data-custom-select
                                        class="h-[58px] w-full rounded-[18px] border border-white/8 bg-[#161e34] px-4 text-[15px] text-white outline-none transition focus:border-[#5d66ff]"
                                    >
                                        <option value="default" @selected($ogImageSource === 'default')>{{ $selectedPage === 'blog' ? 'Profile Avatar (default)' : 'Branded OG Banner (og-default.jpg)' }}</option>
                                        <option value="avatar" @selected($ogImageSource === 'avatar')>Profile Avatar</option>
                                        <option value="custom" @selected($ogImageSource === 'custom')>Custom Upload</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="page-og-description" class="mb-2 block text-[14px] font-medium text-white/85">OG Description</label>
                                <textarea
                                    id="page-og-description"
                                    name="og_description"
                                    rows="2"
                                    maxlength="1000"
                                    placeholder="Defaults to Meta Description"
                                    class="w-full rounded-[14px] border border-white/8 bg-white/[0.04] p-3.5 text-[14px] text-white outline-none transition placeholder:text-white/32 focus:border-[#5d66ff]"
                                >{{ old('og_description', $stored['og_description'] ?? '') }}</textarea>
                            </div>

                            <div id="page-og-custom-box" class="{{ $ogImageSource === 'custom' ? 'flex' : 'hidden' }} flex-wrap items-center gap-4">
                                <input type="hidden" name="remove_og_image" id="page-remove-og-image" value="0">
                                <img id="page-og-preview" src="{{ $currentOgUrl ?? '' }}" alt="OG preview" class="{{ $currentOgUrl ? '' : 'hidden' }} h-24 w-44 rounded-[12px] border border-white/10 object-cover">
                                <label class="inline-flex h-[42px] cursor-pointer items-center gap-2 rounded-[12px] border border-white/10 bg-white/[0.05] px-4 text-[13px] font-medium text-white transition hover:bg-white/[0.09]">
                                    <span>Upload (1200x630)</span>
                                    <input type="file" name="og_image" accept="image/jpeg,image/png,image/webp" class="hidden" data-preview-target="page-og-preview" data-remove-target="page-remove-og-image">
                                </label>
                                <button type="button" id="page-clear-og-btn" class="{{ $currentOgUrl ? '' : 'hidden' }} text-[13px] text-[#ff9a9a] hover:underline">Remove</button>
                                @error('og_image')
                                    <p class="w-full text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                                @enderror
                            </div>
                        </fieldset>

                        <fieldset class="space-y-4 border-t border-white/6 pt-6">
                            <legend class="text-[13px] font-semibold uppercase tracking-[0.16em] text-[#8e95ff]">X / Twitter Card</legend>
                            <input type="hidden" name="twitter_use_og" value="0">
                            <label class="inline-flex cursor-pointer items-center gap-2.5 text-[14px] text-white/85">
                                <input id="page-twitter-use-og" type="checkbox" name="twitter_use_og" value="1" @checked($twitterUseOg) class="h-4 w-4 rounded accent-[#5d66ff]">
                                <span>Use Open Graph values</span>
                            </label>

                            <div id="page-twitter-custom-fields" class="{{ $twitterUseOg ? 'hidden' : 'space-y-4' }}">
                                <div class="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <label for="page-twitter-title" class="mb-2 block text-[14px] font-medium text-white/85">Twitter Title</label>
                                        <input
                                            id="page-twitter-title"
                                            name="twitter_title"
                                            type="text"
                                            maxlength="255"
                                            value="{{ old('twitter_title', $stored['twitter_title'] ?? '') }}"
                                            class="h-[58px] w-full rounded-[18px] border border-white/8 bg-white/[0.04] px-4 text-[14px] text-white outline-none transition focus:border-[#5d66ff]"
                                        >
                                    </div>
                                    <div>
                                        <label for="page-twitter-image-source" class="mb-2 block text-[14px] font-medium text-white/85">Twitter Image Source</label>
                                        <select
                                            id="page-twitter-image-source"
                                            name="twitter_image_source"
                                            data-custom-select
                                            class="h-[58px] w-full rounded-[18px] border border-white/8 bg-[#161e34] px-4 text-[15px] text-white outline-none transition focus:border-[#5d66ff]"
                                        >
                                            <option value="og" @selected($twitterImageSource === 'og')>Same as OG image</option>
                                            <option value="avatar" @selected($twitterImageSource === 'avatar')>Profile Avatar</option>
                                            <option value="custom" @selected($twitterImageSource === 'custom')>Custom Upload</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label for="page-twitter-description" class="mb-2 block text-[14px] font-medium text-white/85">Twitter Description</label>
                                    <textarea
                                        id="page-twitter-description"
                                        name="twitter_description"
                                        rows="2"
                                        maxlength="1000"
                                        class="w-full rounded-[14px] border border-white/8 bg-white/[0.04] p-3.5 text-[14px] text-white outline-none transition focus:border-[#5d66ff]"
                                    >{{ old('twitter_description', $stored['twitter_description'] ?? '') }}</textarea>
                                </div>

                                <div id="page-twitter-custom-box" class="{{ $twitterImageSource === 'custom' ? 'flex' : 'hidden' }} flex-wrap items-center gap-4">
                                    <input type="hidden" name="remove_twitter_image" id="page-remove-tw-image" value="0">
                                    <img id="page-tw-preview" src="{{ $currentTwUrl ?? '' }}" alt="Twitter preview" class="{{ $currentTwUrl ? '' : 'hidden' }} h-24 w-44 rounded-[12px] border border-white/10 object-cover">
                                    <label class="inline-flex h-[42px] cursor-pointer items-center gap-2 rounded-[12px] border border-white/10 bg-white/[0.05] px-4 text-[13px] font-medium text-white transition hover:bg-white/[0.09]">
                                        <span>Upload</span>
                                        <input type="file" name="twitter_image" accept="image/jpeg,image/png,image/webp" class="hidden" data-preview-target="page-tw-preview" data-remove-target="page-remove-tw-image">
                                    </label>
                                    <button type="button" id="page-clear-tw-btn" class="{{ $currentTwUrl ? '' : 'hidden' }} text-[13px] text-[#ff9a9a] hover:underline">Remove</button>
                                    @error('twitter_image')
                                        <p class="w-full text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </fieldset>
                    </div>
                </section>
            </div>

            <aside class="space-y-6">
                <section class="rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] p-5 shadow-[0_24px_50px_rgba(2,8,22,0.24)]">
                    <h3 class="text-[16px] font-semibold text-white">Actions</h3>
                    <p class="mt-1 text-[13px] text-white/55">
                        {{ $isCustomized ? 'This page is currently using custom JSON overrides.' : 'This page is currently using automatic dynamic defaults.' }}
                    </p>

                    <div class="mt-4 flex flex-wrap items-center gap-2.5">
                        <button type="submit" class="inline-flex h-[46px] flex-1 items-center justify-center rounded-[14px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-5 text-[14px] font-medium text-white shadow-[0_14px_24px_rgba(90,86,255,0.22)] transition hover:brightness-110">
                            Save SEO Settings
                        </button>
                        @if ($isCustomized)
                            <button type="submit" form="reset-page-seo-form" class="inline-flex h-[46px] items-center justify-center rounded-[14px] border border-[#ff8a8a]/30 bg-[#3b2228]/50 px-4 text-[13px] font-medium text-[#ff9a9a] transition hover:bg-[#3b2228]">
                                Reset
                            </button>
                        @endif
                    </div>
                </section>

                <section class="rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] p-5 shadow-[0_24px_50px_rgba(2,8,22,0.24)]">
                    <p class="text-[12px] font-semibold uppercase tracking-[0.22em] text-white/48">Live Social Preview</p>
                    <div class="mt-4 overflow-hidden rounded-[18px] border border-white/8 bg-[#121a31]">
                        @if (! empty($effective['og_image']))
                            <img src="{{ $effective['og_image'] }}" alt="{{ $effective['og_title'] }}" class="aspect-[1200/630] w-full object-cover">
                        @else
                            <div class="grid aspect-[1200/630] place-items-center bg-white/[0.02] text-[12px] text-white/40">No OG image active</div>
                        @endif
                        <div class="space-y-1.5 p-4">
                            <p class="text-[11px] uppercase tracking-wider text-[#8e95ff]">{{ parse_url((string) ($effective['canonical'] ?? url('/')), PHP_URL_HOST) ?: 'rukhumuddin.in' }}</p>
                            <p class="line-clamp-2 text-[15px] font-semibold leading-snug text-white">{{ $effective['og_title'] }}</p>
                            <p class="line-clamp-2 text-[12px] leading-relaxed text-white/60">{{ $effective['og_description'] }}</p>
                        </div>
                    </div>
                </section>
            </aside>
        </form>

        @if ($isCustomized)
            <form id="reset-page-seo-form" method="POST" action="{{ route('admin.seo.reset', $selectedPage) }}" onsubmit="return confirm('Reset {{ addslashes($pageInfo['label']) }} SEO back to dynamic defaults?');" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endif
    </div>

    <script>
        (() => {
            document.querySelectorAll('[data-char-count-target]').forEach((field) => {
                const counter = document.getElementById(field.dataset.charCountTarget);
                if (!counter) return;
                const update = () => { counter.textContent = String(field.value.length); };
                field.addEventListener('input', update);
                update();
            });

            const ogSource = document.getElementById('page-og-image-source');
            const ogCustomBox = document.getElementById('page-og-custom-box');
            const twUseOg = document.getElementById('page-twitter-use-og');
            const twCustomFields = document.getElementById('page-twitter-custom-fields');
            const twSource = document.getElementById('page-twitter-image-source');
            const twCustomBox = document.getElementById('page-twitter-custom-box');

            const syncSeoBoxes = () => {
                if (ogSource && ogCustomBox) {
                    const showOg = ogSource.value === 'custom';
                    ogCustomBox.classList.toggle('hidden', !showOg);
                    ogCustomBox.classList.toggle('flex', showOg);
                }
                if (twUseOg && twCustomFields) {
                    const customTw = !twUseOg.checked;
                    twCustomFields.classList.toggle('hidden', !customTw);
                    twCustomFields.classList.toggle('space-y-4', customTw);
                }
                if (twSource && twCustomBox) {
                    const showTw = twSource.value === 'custom';
                    twCustomBox.classList.toggle('hidden', !showTw);
                    twCustomBox.classList.toggle('flex', showTw);
                }
            };

            ogSource?.addEventListener('change', syncSeoBoxes);
            twUseOg?.addEventListener('change', syncSeoBoxes);
            twSource?.addEventListener('change', syncSeoBoxes);
            syncSeoBoxes();

            document.querySelectorAll('[data-preview-target]').forEach((input) => {
                input.addEventListener('change', () => {
                    const file = input.files?.[0];
                    const preview = document.getElementById(input.dataset.previewTarget);
                    const removeField = document.getElementById(input.dataset.removeTarget);
                    if (!file || !preview) return;
                    preview.src = URL.createObjectURL(file);
                    preview.classList.remove('hidden');
                    if (removeField) removeField.value = '0';
                    preview.parentElement?.querySelector('button')?.classList.remove('hidden');
                });
            });

            document.getElementById('page-clear-og-btn')?.addEventListener('click', (e) => {
                const preview = document.getElementById('page-og-preview');
                const removeField = document.getElementById('page-remove-og-image');
                if (preview) { preview.src = ''; preview.classList.add('hidden'); }
                if (removeField) removeField.value = '1';
                e.currentTarget.classList.add('hidden');
            });

            document.getElementById('page-clear-tw-btn')?.addEventListener('click', (e) => {
                const preview = document.getElementById('page-tw-preview');
                const removeField = document.getElementById('page-remove-tw-image');
                if (preview) { preview.src = ''; preview.classList.add('hidden'); }
                if (removeField) removeField.value = '1';
                e.currentTarget.classList.add('hidden');
            });
        })();
    </script>
</x-layouts.admin>
