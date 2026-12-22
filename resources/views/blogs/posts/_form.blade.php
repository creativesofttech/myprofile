@php
    $isEdit = isset($post);
    $hasSeoErrors = collect($errors->keys())->contains(fn (string $key) => str_starts_with($key, 'seo.'));
    $initialTab = $hasSeoErrors ? 'seo' : 'content';

    $selectedCategoryIds = collect(old('category_ids', $isEdit ? $post->categories->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
    $selectedTagIds = collect(old('tag_ids', $isEdit ? $post->tags->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();

    $statusValue = old('status', $isEdit ? $post->status : 'draft');
    $publishedAtValue = old(
        'published_at',
        $isEdit && $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '',
    );
    $ogImageSource = old('seo.og_image_source', $seo->og_image_source ?? 'default');
    $twitterUseOg = (bool) old('seo.twitter_use_og', $seo?->twitter_use_og ?? true);
    $twitterImageSource = old('seo.twitter_image_source', $seo->twitter_image_source ?? 'og');

    $currentFeaturedUrl = $isEdit ? $post->featured_image_url : null;
    $currentOgUrl = $seo?->og_image_url;
    $currentTwUrl = $seo?->twitter_image_url;
@endphp

<div class="space-y-6" data-blog-editor-root data-initial-tab="{{ $initialTab }}" data-is-edit="{{ $isEdit ? '1' : '0' }}">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.blog-posts.index') }}" class="inline-flex items-center gap-2 text-[14px] font-medium text-[#8e95ff] transition hover:underline">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>All posts</span>
            </a>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h2 class="text-[26px] font-semibold text-white">{{ $isEdit ? 'Edit Post' : 'New Post' }}</h2>
                @if ($isEdit && $post->isLive())
                    <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full border border-[#5d66ff]/35 bg-[#232a5c] px-3 py-1 text-[12px] font-medium text-[#a3abff] transition hover:brightness-110">
                        <span>Live: /blog/{{ $post->slug }}</span>
                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M14 4h6v6M10 14 20 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                @elseif ($isEdit && $post->isScheduled())
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#f59e0b]/35 bg-[#3a2a12] px-3 py-1 text-[12px] font-medium text-[#fbbf24]">
                        Scheduled: {{ $post->published_at->format('d M Y, h:i A') }} IST
                    </span>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @if (session('status'))
                <div class="inline-flex rounded-full border border-[#2b8f52]/40 bg-[#173922] px-4 py-2 text-[14px] text-[#79df99]">
                    {{ session('status') }}
                </div>
            @endif
            <div class="inline-flex rounded-full border border-white/8 bg-white/[0.04] p-1">
                <button
                    type="button"
                    data-editor-tab-btn="content"
                    class="rounded-full px-4 py-1.5 text-[13px] font-medium transition"
                >
                    Content
                </button>
                <button
                    type="button"
                    data-editor-tab-btn="seo"
                    class="rounded-full px-4 py-1.5 text-[13px] font-medium transition"
                >
                    SEO
                </button>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="rounded-[18px] border border-[#ff8a8a]/35 bg-[#3b2228] px-5 py-4 text-[14px] text-[#ffb1b1]">
            Please fix the highlighted fields below before saving.
        </div>
    @endif

    <form
        id="blog-post-form"
        method="POST"
        action="{{ $isEdit ? route('admin.blog-posts.update', $post) : route('admin.blog-posts.store') }}"
        enctype="multipart/form-data"
        class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_350px]"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="min-w-0 space-y-6">
            <section data-editor-tab-panel="content" class="rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] p-5 shadow-[0_24px_50px_rgba(2,8,22,0.24)] sm:p-7">
                <h3 class="text-[18px] font-semibold text-white">Article</h3>
                <div class="mt-5 space-y-5">
                    <div>
                        <label for="blog-title" class="mb-2 block text-[14px] font-medium text-white/85">Title *</label>
                        <input
                            id="blog-title"
                            name="title"
                            type="text"
                            maxlength="255"
                            required
                            value="{{ old('title', $post->title ?? '') }}"
                            placeholder="Enter article title"
                            class="h-[52px] w-full rounded-[16px] border border-white/8 bg-white/[0.04] px-4 text-[15px] text-white outline-none transition placeholder:text-white/35 focus:border-[#5d66ff]"
                        >
                        @error('title')
                            <p class="mt-1.5 text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="blog-slug" class="mb-2 block text-[14px] font-medium text-white/85">Slug</label>
                        <div class="flex items-center gap-2">
                            <span class="shrink-0 text-[14px] text-white/48">/blog/</span>
                            <input
                                id="blog-slug"
                                name="slug"
                                type="text"
                                maxlength="191"
                                value="{{ old('slug', $post->slug ?? '') }}"
                                placeholder="auto-generated-from-title"
                                class="h-[48px] w-full rounded-[16px] border border-white/8 bg-white/[0.04] px-4 text-[14px] text-white outline-none transition placeholder:text-white/35 focus:border-[#5d66ff]"
                            >
                        </div>
                        <p class="mt-1.5 text-[12px] text-white/48">Leave blank to auto-generate from title. Kept unique automatically.</p>
                        @error('slug')
                            <p class="mt-1.5 text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="blog-intro" class="mb-2 block text-[14px] font-medium text-white/85">Intro / Excerpt *</label>
                        <textarea
                            id="blog-intro"
                            name="intro"
                            rows="3"
                            maxlength="2000"
                            required
                            placeholder="Write a concise summary shown on blog cards and article headers..."
                            class="w-full rounded-[16px] border border-white/8 bg-white/[0.04] p-4 text-[14px] leading-relaxed text-white outline-none transition placeholder:text-white/35 focus:border-[#5d66ff]"
                        >{{ old('intro', $post->intro ?? '') }}</textarea>
                        @error('intro')
                            <p class="mt-1.5 text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <span class="mb-2 block text-[14px] font-medium text-white/85">Content *</span>
                        <div
                            data-rich-text-root
                            data-input-name="content"
                            data-initial-content="{{ old('content', $post->content ?? '') }}"
                            data-placeholder="Write the article... Use H2 headings to generate the table of contents."
                        ></div>
                        <p class="mt-1.5 text-[12px] text-white/48">Tip: Use Heading 2 (H2) sections to automatically generate the article Table of Contents.</p>
                        @error('content')
                            <p class="mt-1.5 text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <section data-editor-tab-panel="seo" class="hidden rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] p-5 shadow-[0_24px_50px_rgba(2,8,22,0.24)] sm:p-7">
                <div>
                    <h3 class="text-[18px] font-semibold text-white">Post SEO</h3>
                    <p class="mt-1 text-[13px] text-white/55">Empty fields automatically fall back to the post title, intro, and featured image.</p>
                </div>

                <div class="mt-6 space-y-7">
                    <fieldset class="space-y-4">
                        <legend class="text-[13px] font-semibold uppercase tracking-[0.16em] text-[#8e95ff]">Search Engine</legend>
                        <div>
                            <label for="seo-meta-title" class="mb-2 block text-[14px] font-medium text-white/85">Meta Title</label>
                            <input
                                id="seo-meta-title"
                                name="seo[meta_title]"
                                type="text"
                                maxlength="255"
                                value="{{ old('seo.meta_title', $seo->meta_title ?? '') }}"
                                placeholder="Defaults to the post title"
                                data-char-count-target="seo-meta-title-count"
                                class="h-[48px] w-full rounded-[14px] border border-white/8 bg-white/[0.04] px-4 text-[14px] text-white outline-none transition placeholder:text-white/35 focus:border-[#5d66ff]"
                            >
                            <p class="mt-1 text-[12px] text-white/48"><span id="seo-meta-title-count">{{ strlen((string) old('seo.meta_title', $seo->meta_title ?? '')) }}</span>/60 recommended</p>
                            @error('seo.meta_title')
                                <p class="mt-1 text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="seo-meta-description" class="mb-2 block text-[14px] font-medium text-white/85">Meta Description</label>
                            <textarea
                                id="seo-meta-description"
                                name="seo[meta_description]"
                                rows="3"
                                maxlength="1000"
                                placeholder="Defaults to the intro excerpt"
                                data-char-count-target="seo-meta-desc-count"
                                class="w-full rounded-[14px] border border-white/8 bg-white/[0.04] p-3.5 text-[14px] text-white outline-none transition placeholder:text-white/35 focus:border-[#5d66ff]"
                            >{{ old('seo.meta_description', $seo->meta_description ?? '') }}</textarea>
                            <p class="mt-1 text-[12px] text-white/48"><span id="seo-meta-desc-count">{{ strlen((string) old('seo.meta_description', $seo->meta_description ?? '')) }}</span>/160 recommended</p>
                            @error('seo.meta_description')
                                <p class="mt-1 text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="seo-meta-keywords" class="mb-2 block text-[14px] font-medium text-white/85">Meta Keywords</label>
                            <input
                                id="seo-meta-keywords"
                                name="seo[meta_keywords]"
                                type="text"
                                maxlength="1000"
                                value="{{ old('seo.meta_keywords', $seo->meta_keywords ?? '') }}"
                                placeholder="laravel, php, full stack development..."
                                class="h-[48px] w-full rounded-[14px] border border-white/8 bg-white/[0.04] px-4 text-[14px] text-white outline-none transition placeholder:text-white/35 focus:border-[#5d66ff]"
                            >
                            <p class="mt-1 text-[12px] text-white/48">Comma-separated keywords.</p>
                        </div>
                    </fieldset>

                    <fieldset class="space-y-4 border-t border-white/6 pt-6">
                        <legend class="text-[13px] font-semibold uppercase tracking-[0.16em] text-[#8e95ff]">Open Graph (Facebook, LinkedIn, WhatsApp)</legend>
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label for="seo-og-title" class="mb-2 block text-[14px] font-medium text-white/85">OG Title</label>
                                <input
                                    id="seo-og-title"
                                    name="seo[og_title]"
                                    type="text"
                                    maxlength="255"
                                    value="{{ old('seo.og_title', $seo->og_title ?? '') }}"
                                    placeholder="Defaults to meta title"
                                    class="h-[58px] w-full rounded-[18px] border border-white/8 bg-white/[0.04] px-4 text-[14px] text-white outline-none transition placeholder:text-white/35 focus:border-[#5d66ff]"
                                >
                            </div>
                            <div>
                                <label for="seo-og-image-source" class="mb-2 block text-[14px] font-medium text-white/85">OG Image Source</label>
                                <select
                                    id="seo-og-image-source"
                                    name="seo[og_image_source]"
                                    data-custom-select
                                    class="h-[58px] w-full rounded-[18px] border border-white/8 bg-[#161e34] px-4 text-[15px] text-white outline-none transition focus:border-[#5d66ff]"
                                >
                                    <option value="default" @selected($ogImageSource === 'default')>Site default</option>
                                    <option value="featured" @selected($ogImageSource === 'featured')>Featured image</option>
                                    <option value="custom" @selected($ogImageSource === 'custom')>Custom upload</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="seo-og-description" class="mb-2 block text-[14px] font-medium text-white/85">OG Description</label>
                            <textarea
                                id="seo-og-description"
                                name="seo[og_description]"
                                rows="2"
                                maxlength="1000"
                                placeholder="Defaults to meta description"
                                class="w-full rounded-[14px] border border-white/8 bg-white/[0.04] p-3.5 text-[14px] text-white outline-none transition placeholder:text-white/35 focus:border-[#5d66ff]"
                            >{{ old('seo.og_description', $seo->og_description ?? '') }}</textarea>
                        </div>

                        <div id="seo-og-custom-box" class="{{ $ogImageSource === 'custom' ? 'flex' : 'hidden' }} flex-wrap items-center gap-4">
                            <input type="hidden" name="seo[remove_og_image]" id="seo-remove-og-image" value="0">
                            <img id="seo-og-preview" src="{{ $currentOgUrl ?? '' }}" alt="OG preview" class="{{ $currentOgUrl ? '' : 'hidden' }} h-24 w-44 rounded-[12px] border border-white/10 object-cover">
                            <label class="inline-flex h-[42px] cursor-pointer items-center gap-2 rounded-[12px] border border-white/10 bg-white/[0.05] px-4 text-[13px] font-medium text-white transition hover:bg-white/[0.09]">
                                <span>Upload (1200x630)</span>
                                <input type="file" name="seo[og_image]" accept="image/jpeg,image/png,image/webp" class="hidden" data-preview-target="seo-og-preview" data-remove-target="seo-remove-og-image">
                            </label>
                            <button type="button" id="seo-clear-og-btn" class="{{ $currentOgUrl ? '' : 'hidden' }} text-[13px] text-[#ff9a9a] hover:underline">Remove</button>
                            @error('seo.og_image')
                                <p class="w-full text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                            @enderror
                        </div>
                    </fieldset>

                    <fieldset class="space-y-4 border-t border-white/6 pt-6">
                        <legend class="text-[13px] font-semibold uppercase tracking-[0.16em] text-[#8e95ff]">X / Twitter Card</legend>
                        <input type="hidden" name="seo[twitter_use_og]" value="0">
                        <label class="inline-flex cursor-pointer items-center gap-2.5 text-[14px] text-white/85">
                            <input id="seo-twitter-use-og" type="checkbox" name="seo[twitter_use_og]" value="1" @checked($twitterUseOg) class="h-4 w-4 rounded accent-[#5d66ff]">
                            <span>Use Open Graph values</span>
                        </label>

                        <div id="seo-twitter-custom-fields" class="{{ $twitterUseOg ? 'hidden' : 'space-y-4' }}">
                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <label for="seo-twitter-title" class="mb-2 block text-[14px] font-medium text-white/85">Twitter Title</label>
                                    <input
                                        id="seo-twitter-title"
                                        name="seo[twitter_title]"
                                        type="text"
                                        maxlength="255"
                                        value="{{ old('seo.twitter_title', $seo->twitter_title ?? '') }}"
                                        class="h-[58px] w-full rounded-[18px] border border-white/8 bg-white/[0.04] px-4 text-[14px] text-white outline-none transition focus:border-[#5d66ff]"
                                    >
                                </div>
                                <div>
                                    <label for="seo-twitter-image-source" class="mb-2 block text-[14px] font-medium text-white/85">Twitter Image Source</label>
                                    <select
                                        id="seo-twitter-image-source"
                                        name="seo[twitter_image_source]"
                                        data-custom-select
                                        class="h-[58px] w-full rounded-[18px] border border-white/8 bg-[#161e34] px-4 text-[15px] text-white outline-none transition focus:border-[#5d66ff]"
                                    >
                                        <option value="og" @selected($twitterImageSource === 'og')>Same as OG image</option>
                                        <option value="featured" @selected($twitterImageSource === 'featured')>Featured image</option>
                                        <option value="custom" @selected($twitterImageSource === 'custom')>Custom upload</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="seo-twitter-description" class="mb-2 block text-[14px] font-medium text-white/85">Twitter Description</label>
                                <textarea
                                    id="seo-twitter-description"
                                    name="seo[twitter_description]"
                                    rows="2"
                                    maxlength="1000"
                                    class="w-full rounded-[14px] border border-white/8 bg-white/[0.04] p-3.5 text-[14px] text-white outline-none transition focus:border-[#5d66ff]"
                                >{{ old('seo.twitter_description', $seo->twitter_description ?? '') }}</textarea>
                            </div>

                            <div id="seo-twitter-custom-box" class="{{ $twitterImageSource === 'custom' ? 'flex' : 'hidden' }} flex-wrap items-center gap-4">
                                <input type="hidden" name="seo[remove_twitter_image]" id="seo-remove-tw-image" value="0">
                                <img id="seo-tw-preview" src="{{ $currentTwUrl ?? '' }}" alt="Twitter preview" class="{{ $currentTwUrl ? '' : 'hidden' }} h-24 w-44 rounded-[12px] border border-white/10 object-cover">
                                <label class="inline-flex h-[42px] cursor-pointer items-center gap-2 rounded-[12px] border border-white/10 bg-white/[0.05] px-4 text-[13px] font-medium text-white transition hover:bg-white/[0.09]">
                                    <span>Upload</span>
                                    <input type="file" name="seo[twitter_image]" accept="image/jpeg,image/png,image/webp" class="hidden" data-preview-target="seo-tw-preview" data-remove-target="seo-remove-tw-image">
                                </label>
                                <button type="button" id="seo-clear-tw-btn" class="{{ $currentTwUrl ? '' : 'hidden' }} text-[13px] text-[#ff9a9a] hover:underline">Remove</button>
                                @error('seo.twitter_image')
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
                <label for="blog-status" class="mb-2 block text-[14px] font-medium text-white/85">Status</label>
                <select
                    id="blog-status"
                    name="status"
                    data-custom-select
                    class="h-[58px] w-full rounded-[18px] border border-white/8 bg-[#161e34] px-4 text-[15px] text-white outline-none transition focus:border-[#5d66ff]"
                >
                    <option value="draft" @selected($statusValue === 'draft')>Draft</option>
                    <option value="scheduled" @selected($statusValue === 'scheduled')>Scheduled</option>
                    <option value="published" @selected($statusValue === 'published')>Published</option>
                </select>

                <div id="blog-schedule-box" class="mt-4">
                    <label for="blog-published-at" class="mb-2 block text-[13px] font-medium text-white/80">
                        Publish Date &amp; Time <span class="text-white/45">(IST)</span>
                    </label>
                    <input
                        id="blog-published-at"
                        name="published_at"
                        type="datetime-local"
                        value="{{ $publishedAtValue }}"
                        class="h-[48px] w-full rounded-[14px] border border-white/8 bg-white/[0.04] px-3.5 text-[14px] text-white outline-none transition focus:border-[#5d66ff]"
                    >
                    <p class="mt-1.5 text-[12px] text-white/48">Required when status is Scheduled. Goes live automatically at this time.</p>
                    @error('published_at')
                        <p class="mt-1.5 text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                    @enderror
                </div>

                @if ($isEdit && $post->published_at)
                    <p class="mt-3 text-[12px] text-white/55">
                        {{ $post->isScheduled() ? 'Scheduled for' : 'Published' }} {{ $post->published_at->format('d M Y, h:i A') }}
                    </p>
                @endif

                <div class="mt-4 flex flex-wrap items-center gap-2.5">
                    <button type="submit" name="save_action" value="save" class="inline-flex h-[46px] items-center justify-center rounded-[14px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-5 text-[14px] font-medium text-white shadow-[0_14px_24px_rgba(90,86,255,0.22)] transition hover:brightness-110">
                        Save Post
                    </button>
                    @if (in_array($statusValue, ['draft', 'scheduled'], true))
                        <button type="submit" name="save_action" value="publish" class="inline-flex h-[46px] items-center justify-center rounded-[14px] border border-white/10 bg-white/[0.05] px-4 text-[14px] font-medium text-white/90 transition hover:bg-white/[0.09]">
                            Publish Now
                        </button>
                    @endif
                    @if ($isEdit)
                        <button type="submit" form="delete-blog-post-form" class="ml-auto text-[13px] font-medium text-[#ff9a9a] hover:underline">
                            Delete
                        </button>
                    @endif
                </div>
            </section>

            <section class="rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] p-5 shadow-[0_24px_50px_rgba(2,8,22,0.24)]">
                <h3 class="text-[16px] font-semibold text-white">Featured Image</h3>
                <input type="hidden" name="remove_featured_image" id="blog-remove-featured-image" value="0">

                <div class="mt-4">
                    <img
                        id="blog-featured-preview"
                        src="{{ $currentFeaturedUrl ?? '' }}"
                        alt="Featured image preview"
                        class="{{ $currentFeaturedUrl ? '' : 'hidden' }} aspect-[16/9] w-full rounded-[16px] object-cover"
                    >
                    <div
                        id="blog-featured-empty"
                        class="{{ $currentFeaturedUrl ? 'hidden' : 'grid' }} aspect-[16/9] place-items-center rounded-[16px] border border-dashed border-white/15 bg-white/[0.02] text-[13px] text-white/45"
                    >
                        No image selected
                    </div>
                </div>

                <div class="mt-3 flex items-center gap-3">
                    <label class="inline-flex h-[40px] cursor-pointer items-center gap-2 rounded-[12px] border border-white/10 bg-white/[0.05] px-4 text-[13px] font-medium text-white transition hover:bg-white/[0.09]">
                        <span>Upload</span>
                        <input id="blog-featured-input" type="file" name="featured_image" accept="image/jpeg,image/png,image/webp" class="hidden">
                    </label>
                    <button type="button" id="blog-clear-featured-btn" class="{{ $currentFeaturedUrl ? '' : 'hidden' }} text-[13px] text-[#ff9a9a] hover:underline">
                        Remove
                    </button>
                </div>
                <p class="mt-2 text-[12px] text-white/48">JPG, PNG, or WebP up to 5 MB. Stored automatically as WebP.</p>
                @error('featured_image')
                    <p class="mt-1 text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                @enderror
            </section>

            <section class="rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] p-5 shadow-[0_24px_50px_rgba(2,8,22,0.24)]" data-taxonomy-box="category" data-endpoint="{{ route('admin.blog-categories.store') }}" data-input-name="category_ids[]">
                <h3 class="text-[16px] font-semibold text-white">Categories</h3>
                <div class="mt-3 flex flex-wrap gap-2" data-taxonomy-list>
                    @forelse ($categories as $category)
                        @php($checked = in_array($category->id, $selectedCategoryIds, true))
                        <label class="cursor-pointer">
                            <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" @checked($checked) class="peer sr-only">
                            <span class="inline-flex rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 text-[12px] font-medium text-white/75 transition peer-checked:border-[#5d66ff] peer-checked:bg-[#5d66ff] peer-checked:text-white hover:border-[#5d66ff]/60">
                                {{ $category->name }}
                            </span>
                        </label>
                    @empty
                        <p class="text-[12px] text-white/45" data-taxonomy-empty>No categories yet.</p>
                    @endforelse
                </div>
                <div class="mt-3 flex gap-2">
                    <input type="text" data-taxonomy-input placeholder="New category..." maxlength="120" class="h-[38px] min-w-0 flex-1 rounded-[12px] border border-white/8 bg-white/[0.04] px-3 text-[13px] text-white outline-none transition placeholder:text-white/35 focus:border-[#5d66ff]">
                    <button type="button" data-taxonomy-add class="inline-flex h-[38px] items-center justify-center rounded-[12px] border border-white/10 bg-white/[0.06] px-3.5 text-[12px] font-medium text-white transition hover:bg-white/[0.12]">
                        Add
                    </button>
                </div>
                <p class="mt-1.5 hidden text-[12px] text-[#ff9a9a]" data-taxonomy-error></p>
            </section>

            <section class="rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] p-5 shadow-[0_24px_50px_rgba(2,8,22,0.24)]" data-taxonomy-box="tag" data-endpoint="{{ route('admin.blog-tags.store') }}" data-input-name="tag_ids[]">
                <h3 class="text-[16px] font-semibold text-white">Tags</h3>
                <div class="mt-3 flex flex-wrap gap-2" data-taxonomy-list>
                    @forelse ($tags as $tag)
                        @php($checked = in_array($tag->id, $selectedTagIds, true))
                        <label class="cursor-pointer">
                            <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}" @checked($checked) class="peer sr-only">
                            <span class="inline-flex rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 text-[12px] font-medium text-white/75 transition peer-checked:border-[#5d66ff] peer-checked:bg-[#5d66ff] peer-checked:text-white hover:border-[#5d66ff]/60">
                                {{ $tag->name }}
                            </span>
                        </label>
                    @empty
                        <p class="text-[12px] text-white/45" data-taxonomy-empty>No tags yet.</p>
                    @endforelse
                </div>
                <div class="mt-3 flex gap-2">
                    <input type="text" data-taxonomy-input placeholder="New tag..." maxlength="120" class="h-[38px] min-w-0 flex-1 rounded-[12px] border border-white/8 bg-white/[0.04] px-3 text-[13px] text-white outline-none transition placeholder:text-white/35 focus:border-[#5d66ff]">
                    <button type="button" data-taxonomy-add class="inline-flex h-[38px] items-center justify-center rounded-[12px] border border-white/10 bg-white/[0.06] px-3.5 text-[12px] font-medium text-white transition hover:bg-white/[0.12]">
                        Add
                    </button>
                </div>
                <p class="mt-1.5 hidden text-[12px] text-[#ff9a9a]" data-taxonomy-error></p>
            </section>
        </aside>
    </form>

    @if ($isEdit)
        <form id="delete-blog-post-form" method="POST" action="{{ route('admin.blog-posts.destroy', $post) }}" onsubmit="return confirm('Delete this blog post permanently?');" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endif
</div>

<script>
    (() => {
        const root = document.querySelector('[data-blog-editor-root]');
        if (!root) return;

        const tabButtons = root.querySelectorAll('[data-editor-tab-btn]');
        const tabPanels = root.querySelectorAll('[data-editor-tab-panel]');
        const setTab = (target) => {
            tabButtons.forEach((btn) => {
                const active = btn.dataset.editorTabBtn === target;
                btn.classList.toggle('bg-[#5d66ff]', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('text-white/68', !active);
            });
            tabPanels.forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.editorTabPanel !== target);
            });
        };

        setTab(root.dataset.initialTab || 'content');
        tabButtons.forEach((btn) => btn.addEventListener('click', () => setTab(btn.dataset.editorTabBtn)));

        const titleInput = document.getElementById('blog-title');
        const slugInput = document.getElementById('blog-slug');
        let slugTouched = root.dataset.isEdit === '1' || (slugInput?.value.trim() !== '');
        const slugify = (val) => val
            .toLowerCase()
            .normalize('NFKD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');

        slugInput?.addEventListener('input', () => {
            slugTouched = slugInput.value.trim() !== '';
        });

        titleInput?.addEventListener('input', () => {
            if (!slugTouched && slugInput) {
                slugInput.value = slugify(titleInput.value);
            }
        });

        document.querySelectorAll('[data-char-count-target]').forEach((field) => {
            const counter = document.getElementById(field.dataset.charCountTarget);
            if (!counter) return;
            const update = () => { counter.textContent = String(field.value.length); };
            field.addEventListener('input', update);
            update();
        });

        const featuredInput = document.getElementById('blog-featured-input');
        const featuredPreview = document.getElementById('blog-featured-preview');
        const featuredEmpty = document.getElementById('blog-featured-empty');
        const removeFeaturedInput = document.getElementById('blog-remove-featured-image');
        const clearFeaturedBtn = document.getElementById('blog-clear-featured-btn');

        featuredInput?.addEventListener('change', () => {
            const file = featuredInput.files?.[0];
            if (!file) return;
            if (featuredPreview) {
                featuredPreview.src = URL.createObjectURL(file);
                featuredPreview.classList.remove('hidden');
            }
            featuredEmpty?.classList.add('hidden');
            clearFeaturedBtn?.classList.remove('hidden');
            if (removeFeaturedInput) removeFeaturedInput.value = '0';
        });

        clearFeaturedBtn?.addEventListener('click', () => {
            if (featuredInput) featuredInput.value = '';
            if (featuredPreview) {
                featuredPreview.src = '';
                featuredPreview.classList.add('hidden');
            }
            featuredEmpty?.classList.remove('hidden');
            clearFeaturedBtn.classList.add('hidden');
            if (removeFeaturedInput) removeFeaturedInput.value = '1';
        });

        const ogSource = document.getElementById('seo-og-image-source');
        const ogCustomBox = document.getElementById('seo-og-custom-box');
        const twUseOg = document.getElementById('seo-twitter-use-og');
        const twCustomFields = document.getElementById('seo-twitter-custom-fields');
        const twSource = document.getElementById('seo-twitter-image-source');
        const twCustomBox = document.getElementById('seo-twitter-custom-box');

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

        const statusSelect = document.getElementById('blog-status');
        const publishedAtInput = document.getElementById('blog-published-at');
        const syncScheduleDefault = () => {
            if (!statusSelect || !publishedAtInput) return;
            if (statusSelect.value === 'scheduled' && !publishedAtInput.value) {
                const tomorrow = new Date();
                tomorrow.setDate(tomorrow.getDate() + 1);
                tomorrow.setHours(9, 0, 0, 0);
                const pad = (n) => String(n).padStart(2, '0');
                publishedAtInput.value = `${tomorrow.getFullYear()}-${pad(tomorrow.getMonth() + 1)}-${pad(tomorrow.getDate())}T09:00`;
            }
        };
        statusSelect?.addEventListener('change', syncScheduleDefault);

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

        document.getElementById('seo-clear-og-btn')?.addEventListener('click', (e) => {
            const preview = document.getElementById('seo-og-preview');
            const removeField = document.getElementById('seo-remove-og-image');
            if (preview) { preview.src = ''; preview.classList.add('hidden'); }
            if (removeField) removeField.value = '1';
            e.currentTarget.classList.add('hidden');
        });

        document.getElementById('seo-clear-tw-btn')?.addEventListener('click', (e) => {
            const preview = document.getElementById('seo-tw-preview');
            const removeField = document.getElementById('seo-remove-tw-image');
            if (preview) { preview.src = ''; preview.classList.add('hidden'); }
            if (removeField) removeField.value = '1';
            e.currentTarget.classList.add('hidden');
        });

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        document.querySelectorAll('[data-taxonomy-box]').forEach((box) => {
            const list = box.querySelector('[data-taxonomy-list]');
            const input = box.querySelector('[data-taxonomy-input]');
            const addBtn = box.querySelector('[data-taxonomy-add]');
            const errEl = box.querySelector('[data-taxonomy-error]');
            const endpoint = box.dataset.endpoint;
            const inputName = box.dataset.inputName;

            const submitTerm = async () => {
                const name = input?.value.trim() || '';
                if (!name || !endpoint) return;
                if (errEl) { errEl.textContent = ''; errEl.classList.add('hidden'); }
                addBtn.disabled = true;

                try {
                    const response = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ name }),
                    });
                    const payload = await response.json();

                    if (!response.ok) {
                        const message = payload?.errors?.name?.[0] || payload?.message || 'Unable to add item.';
                        if (errEl) { errEl.textContent = message; errEl.classList.remove('hidden'); }
                        return;
                    }

                    const term = payload.data;
                    box.querySelector('[data-taxonomy-empty]')?.remove();

                    const label = document.createElement('label');
                    label.className = 'cursor-pointer';

                    const checkbox = document.createElement('input');
                    checkbox.type = 'checkbox';
                    checkbox.name = inputName;
                    checkbox.value = String(term.id);
                    checkbox.checked = true;
                    checkbox.className = 'peer sr-only';

                    const pill = document.createElement('span');
                    pill.className = 'inline-flex rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 text-[12px] font-medium text-white/75 transition peer-checked:border-[#5d66ff] peer-checked:bg-[#5d66ff] peer-checked:text-white hover:border-[#5d66ff]/60';
                    pill.textContent = term.name;

                    label.appendChild(checkbox);
                    label.appendChild(pill);
                    list?.appendChild(label);

                    if (input) input.value = '';
                } catch {
                    if (errEl) { errEl.textContent = 'Network error while adding item.'; errEl.classList.remove('hidden'); }
                } finally {
                    addBtn.disabled = false;
                }
            };

            addBtn?.addEventListener('click', submitTerm);
            input?.addEventListener('keydown', (event) => {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    submitTerm();
                }
            });
        });
    })();
</script>
