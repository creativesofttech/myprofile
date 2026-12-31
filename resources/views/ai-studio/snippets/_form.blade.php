@php
    $isEdit = isset($snippet);
    $inputClass = 'h-[56px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.03)] outline-none transition placeholder:text-white/28 focus:border-[#5d66ff] focus:bg-white/[0.05]';
    $textareaClass = 'w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] p-4 text-[14px] leading-relaxed text-white outline-none transition placeholder:text-white/28 focus:border-[#5d66ff] focus:bg-white/[0.05]';
    $selectedCategory = old('category', $snippet->category ?? $categories[0]);
    $selectedLanguage = old('language', $snippet->language ?? 'php');
@endphp

<div class="space-y-6">
    <section class="rounded-[30px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.28)]">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/6 px-5 py-6 sm:px-7">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.ai-code-snippets.index') }}" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white transition hover:bg-white/[0.08]">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M15 6 9 12l6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                <div>
                    <h2 class="text-[26px] font-semibold text-white">{{ $isEdit ? 'Edit AI Snippet' : 'New AI Snippet' }}</h2>
                    <p class="mt-1 text-[14px] text-white/58">Publish reusable code patterns or structured prompts for other developers.</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ $isEdit ? route('admin.ai-code-snippets.update', $snippet) : route('admin.ai-code-snippets.store') }}" class="p-5 sm:p-7">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
                <div class="space-y-5 rounded-[26px] border border-white/6 bg-white/[0.03] p-5 sm:p-6">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="title" class="mb-2 block text-[14px] font-medium text-white/82">Snippet Title *</label>
                            <input id="title" name="title" type="text" required value="{{ old('title', $snippet->title ?? '') }}" placeholder="e.g. Idempotent Webhook Verification" class="{{ $inputClass }}">
                            @error('title')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="slug" class="mb-2 block text-[14px] font-medium text-white/82">Slug (optional)</label>
                            <input id="slug" name="slug" type="text" value="{{ old('slug', $snippet->slug ?? '') }}" placeholder="auto-generated-from-title" class="{{ $inputClass }}">
                            @error('slug')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="category" class="mb-2 block text-[14px] font-medium text-white/82">Category *</label>
                            <select id="category" name="category" data-custom-select class="h-[56px] w-full rounded-[18px] border border-white/8 bg-[#161e34] px-4 text-[15px] text-white outline-none focus:border-[#5d66ff]">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}" @selected($selectedCategory === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="language" class="mb-2 block text-[14px] font-medium text-white/82">Language *</label>
                            <select id="language" name="language" data-custom-select class="h-[56px] w-full rounded-[18px] border border-white/8 bg-[#161e34] px-4 text-[15px] text-white outline-none focus:border-[#5d66ff]">
                                @foreach ($languages as $value => $label)
                                    <option value="{{ $value }}" @selected($selectedLanguage === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('language')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="summary" class="mb-2 block text-[14px] font-medium text-white/82">When to Use / Summary *</label>
                        <textarea id="summary" name="summary" rows="2" required placeholder="Briefly explain the problem this snippet solves..." class="{{ $textareaClass }}">{{ old('summary', $snippet->summary ?? '') }}</textarea>
                        @error('summary')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="code" class="mb-2 block text-[14px] font-medium text-white/82">Code / Prompt Content *</label>
                        <textarea id="code" name="code" rows="11" required placeholder="Paste clean, copyable code or prompt template..." class="{{ $textareaClass }} font-mono text-[13px]">{{ old('code', $snippet->code ?? '') }}</textarea>
                        @error('code')<p class="mt-1.5 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="prompt_used" class="mb-2 block text-[14px] font-medium text-white/82">Prompt Pattern Used (optional)</label>
                        <textarea id="prompt_used" name="prompt_used" rows="3" placeholder="Share the prompt or constraints you gave AI to produce this cleanly..." class="{{ $textareaClass }}">{{ old('prompt_used', $snippet->prompt_used ?? '') }}</textarea>
                    </div>
                </div>

                <aside class="space-y-6">
                    <div class="space-y-5 rounded-[26px] border border-white/6 bg-white/[0.03] p-5">
                        <x-admin.switch-toggle
                            id="snippet_active_toggle"
                            name="is_active"
                            title="Visible"
                            description="Display on the public AI Studio page."
                            :checked="(bool) old('is_active', $isEdit ? $snippet->is_active : true)"
                        />
                        <div class="border-t border-white/6 pt-5">
                            <x-admin.switch-toggle
                                id="snippet_featured_toggle"
                                name="is_featured"
                                title="Featured"
                                description="Prioritize this snippet."
                                :checked="(bool) old('is_featured', $isEdit ? $snippet->is_featured : false)"
                            />
                        </div>
                    </div>

                    <div class="space-y-4 rounded-[26px] border border-white/6 bg-white/[0.03] p-5">
                        <div>
                            <label for="related_blog_slug" class="mb-2 block text-[14px] font-medium text-white/82">Related Blog Slug (optional)</label>
                            <input id="related_blog_slug" name="related_blog_slug" type="text" value="{{ old('related_blog_slug', $snippet->related_blog_slug ?? '') }}" placeholder="e.g. modular-laravel-architecture..." class="{{ $inputClass }}">
                        </div>
                        <div>
                            <label for="sort_order" class="mb-2 block text-[14px] font-medium text-white/82">Sort Order</label>
                            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $snippet->sort_order ?? 0) }}" class="{{ $inputClass }}">
                        </div>
                        <div class="flex flex-col gap-2.5 pt-2">
                            <button type="submit" class="inline-flex h-[48px] w-full items-center justify-center rounded-[16px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-6 text-[14px] font-medium text-white shadow-[0_16px_28px_rgba(90,86,255,0.25)] transition hover:brightness-110">
                                {{ $isEdit ? 'Save Changes' : 'Create Snippet' }}
                            </button>
                            <a href="{{ route('admin.ai-code-snippets.index') }}" class="inline-flex h-[44px] w-full items-center justify-center rounded-[16px] border border-white/10 bg-white/[0.04] px-5 text-[14px] font-medium text-white/80 hover:bg-white/[0.08]">Cancel</a>
                        </div>
                    </div>
                </aside>
            </div>
        </form>
    </section>
</div>
