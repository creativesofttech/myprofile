@php
    $isEdit = isset($post);
    $inputClass = 'h-[56px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.03)] outline-none transition placeholder:text-white/28 focus:border-[#5d66ff] focus:bg-white/[0.05]';
    $textareaClass = 'w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] p-4 text-[14px] leading-relaxed text-white outline-none transition placeholder:text-white/28 focus:border-[#5d66ff] focus:bg-white/[0.05]';
    $toolsValue = old('tools_used_input', $isEdit ? implode(', ', $post->tools_used ?? []) : 'Gemini, Canva');
    $currentImage = $isEdit ? $post->image_url : null;
@endphp

<div class="space-y-6">
    <section class="rounded-[30px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.28)]">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/6 px-5 py-6 sm:px-7">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.ai-social-posts.index') }}" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white transition hover:bg-white/[0.08]">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M15 6 9 12l6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                <div>
                    <h2 class="text-[26px] font-semibold text-white">{{ $isEdit ? 'Edit AI Social Creative' : 'New AI Social Creative' }}</h2>
                    <p class="mt-1 text-[14px] text-white/58">Showcase client Instagram posts created with AI workflows.</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ $isEdit ? route('admin.ai-social-posts.update', $post) : route('admin.ai-social-posts.store') }}" enctype="multipart/form-data" class="p-5 sm:p-7">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid gap-6 xl:grid-cols-[330px_minmax(0,1fr)]">
                <aside class="space-y-6">
                    <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5">
                        <p class="text-[12px] font-semibold uppercase tracking-[0.28em] text-white/45">Creative Artwork</p>
                        <div class="mt-4 overflow-hidden rounded-[20px] border border-white/8 bg-[#121a31]">
                            <div class="aspect-[4/5] flex items-center justify-center">
                                <img id="social-preview-img" src="{{ $currentImage ?? '' }}" alt="Creative preview" class="{{ $currentImage ? '' : 'hidden' }} h-full w-full object-cover">
                                <span id="social-preview-empty" class="{{ $currentImage ? 'hidden' : '' }} px-4 text-center text-[14px] text-white/40">4:5 or 1:1 Creative Preview</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <input id="social-image-input" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="block w-full rounded-[16px] border border-white/8 bg-white/[0.03] px-3.5 py-2.5 text-[13px] text-white file:mr-3 file:rounded-full file:border-0 file:bg-[#5c54ff] file:px-3.5 file:py-1.5 file:text-[12px] file:font-medium file:text-white">
                            <p class="mt-2 text-[12px] text-white/45">JPG, PNG, or WebP up to 5MB. Converted to WebP automatically.</p>
                            @error('image')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="space-y-5 rounded-[26px] border border-white/6 bg-white/[0.03] p-5">
                        <x-admin.switch-toggle
                            id="social_active_toggle"
                            name="is_active"
                            title="Visible"
                            description="Show on the public AI Studio page."
                            :checked="(bool) old('is_active', $isEdit ? $post->is_active : true)"
                        />
                        <div class="border-t border-white/6 pt-5">
                            <x-admin.switch-toggle
                                id="social_featured_toggle"
                                name="is_featured"
                                title="Featured"
                                description="Highlight this campaign at the top."
                                :checked="(bool) old('is_featured', $isEdit ? $post->is_featured : false)"
                            />
                        </div>
                    </div>
                </aside>

                <div class="space-y-6">
                    <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 sm:p-6">
                        <div class="grid gap-5 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <label for="title" class="mb-2 block text-[14px] font-medium text-white/82">Campaign / Post Title *</label>
                                <input id="title" name="title" type="text" required value="{{ old('title', $post->title ?? '') }}" placeholder="e.g. Modern Living Room Promo Carousel" class="{{ $inputClass }}">
                                @error('title')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="client_name" class="mb-2 block text-[14px] font-medium text-white/82">Client / Brand Name *</label>
                                <input id="client_name" name="client_name" type="text" required value="{{ old('client_name', $post->client_name ?? '') }}" placeholder="e.g. Interior Choose" class="{{ $inputClass }}">
                                @error('client_name')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="instagram_username" class="mb-2 block text-[14px] font-medium text-white/82">Instagram Handle *</label>
                                <input id="instagram_username" name="instagram_username" type="text" required value="{{ old('instagram_username', $isEdit ? $post->formattedHandle() : '') }}" placeholder="e.g. @interiorchoose" class="{{ $inputClass }}">
                                @error('instagram_username')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="instagram_url" class="mb-2 block text-[14px] font-medium text-white/82">Instagram Post URL *</label>
                                <input id="instagram_url" name="instagram_url" type="url" required value="{{ old('instagram_url', $post->instagram_url ?? '') }}" placeholder="https://www.instagram.com/p/..." class="{{ $inputClass }}">
                                @error('instagram_url')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="post_type" class="mb-2 block text-[14px] font-medium text-white/82">Format *</label>
                                @php($selectedType = old('post_type', $post->post_type ?? 'Carousel'))
                                <select id="post_type" name="post_type" data-custom-select class="h-[56px] w-full rounded-[18px] border border-white/8 bg-[#161e34] px-4 text-[15px] text-white outline-none focus:border-[#5d66ff]">
                                    @foreach ($postTypes as $type)
                                        <option value="{{ $type }}" @selected($selectedType === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                                @error('post_type')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="sort_order" class="mb-2 block text-[14px] font-medium text-white/82">Sort Order</label>
                                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $post->sort_order ?? 0) }}" class="{{ $inputClass }}">
                            </div>

                            <div class="md:col-span-2">
                                <label for="tools_used_input" class="mb-2 block text-[14px] font-medium text-white/82">AI Tools Used (comma-separated)</label>
                                <input id="tools_used_input" name="tools_used_input" type="text" value="{{ $toolsValue }}" placeholder="Gemini, Nano Banana, Canva" class="{{ $inputClass }}">
                            </div>

                            <div class="md:col-span-2">
                                <label for="caption" class="mb-2 block text-[14px] font-medium text-white/82">Post Caption / Hook</label>
                                <textarea id="caption" name="caption" rows="3" placeholder="Highlight the social caption or campaign goal..." class="{{ $textareaClass }}">{{ old('caption', $post->caption ?? '') }}</textarea>
                                @error('caption')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="prompt_used" class="mb-2 block text-[14px] font-medium text-white/82">AI Prompt &amp; Creative Workflow Notes</label>
                                <textarea id="prompt_used" name="prompt_used" rows="3" placeholder="Share how you prompted AI to produce the creative or copy..." class="{{ $textareaClass }}">{{ old('prompt_used', $post->prompt_used ?? '') }}</textarea>
                                @error('prompt_used')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-end gap-3">
                            <a href="{{ route('admin.ai-social-posts.index') }}" class="inline-flex h-[48px] items-center justify-center rounded-[16px] border border-white/10 bg-white/[0.04] px-5 text-[14px] font-medium text-white/80 hover:bg-white/[0.08]">Cancel</a>
                            <button type="submit" class="inline-flex h-[48px] items-center justify-center rounded-[16px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-6 text-[14px] font-medium text-white shadow-[0_16px_28px_rgba(90,86,255,0.25)] transition hover:brightness-110">
                                {{ $isEdit ? 'Save Changes' : 'Create Creative' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>

<script>
    document.getElementById('social-image-input')?.addEventListener('change', function () {
        const file = this.files?.[0];
        const img = document.getElementById('social-preview-img');
        const empty = document.getElementById('social-preview-empty');
        if (!file || !img) return;
        img.src = URL.createObjectURL(file);
        img.classList.remove('hidden');
        empty?.classList.add('hidden');
    });
</script>
