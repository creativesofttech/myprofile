<x-layouts.admin title="Blog Posts" subtitle="Write, publish, and manage articles and per-post SEO" current="blog-posts" mobileCurrent="blog" :user="$user">
    <div class="space-y-6">
        <section class="rounded-[30px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.28)]">
            <div class="flex flex-col gap-5 border-b border-white/6 px-5 py-5 sm:px-7 sm:py-6 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="text-[26px] font-semibold text-white">Blog Posts</h2>
                        <span class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-[12px] text-white/75">
                            {{ $stats['total'] }} {{ str('post')->plural($stats['total']) }}
                        </span>
                        <span class="rounded-full bg-[#173922] px-3 py-1 text-[12px] font-medium text-[#79df99]">
                            {{ $stats['published'] }} published
                        </span>
                        @if (($stats['scheduled'] ?? 0) > 0)
                            <span class="rounded-full border border-[#f59e0b]/35 bg-[#3a2a12] px-3 py-1 text-[12px] font-medium text-[#fbbf24]">
                                {{ $stats['scheduled'] }} scheduled
                            </span>
                        @endif
                        <span class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-[12px] text-white/65">
                            {{ $stats['draft'] }} draft
                        </span>
                    </div>
                    <p class="mt-2 text-[15px] text-white/58">Manage articles, featured WebP images, categories, tags, and SEO settings.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @if (session('status'))
                        <div class="inline-flex rounded-full border border-[#2b8f52]/40 bg-[#173922] px-4 py-2 text-[14px] text-[#79df99]">
                            {{ session('status') }}
                        </div>
                    @endif
                    <a href="{{ route('admin.blog-categories.index') }}" class="inline-flex h-[48px] items-center justify-center rounded-[16px] border border-white/10 bg-white/[0.04] px-4 text-[14px] font-medium text-white/85 transition hover:bg-white/[0.08]">
                        Categories
                    </a>
                    <a href="{{ route('admin.blog-tags.index') }}" class="inline-flex h-[48px] items-center justify-center rounded-[16px] border border-white/10 bg-white/[0.04] px-4 text-[14px] font-medium text-white/85 transition hover:bg-white/[0.08]">
                        Tags
                    </a>
                    <a href="{{ route('admin.blog-posts.create') }}" class="inline-flex h-[48px] items-center justify-center gap-2 rounded-[16px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-5 text-[14px] font-medium text-white shadow-[0_18px_30px_rgba(90,86,255,0.22)] transition hover:brightness-110">
                        <svg viewBox="0 0 24 24" class="h-4.5 w-4.5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span>New Post</span>
                    </a>
                </div>
            </div>

            <div class="border-b border-white/6 px-5 py-4 sm:px-7">
                <form method="GET" action="{{ route('admin.blog-posts.index') }}" class="flex flex-wrap items-center gap-3">
                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search post titles or slugs..."
                        class="h-[58px] w-full max-w-xs rounded-[18px] border border-white/8 bg-white/[0.04] px-4 text-[14px] text-white outline-none transition placeholder:text-white/38 focus:border-[#5d66ff]"
                    >
                    <div class="w-[190px]">
                        <select
                            name="status"
                            data-custom-select
                            onchange="this.form.submit()"
                            class="h-[58px] w-full rounded-[18px] border border-white/8 bg-[#161e34] px-4 text-[15px] text-white outline-none transition focus:border-[#5d66ff]"
                        >
                            <option value="" @selected($status === '')>All statuses</option>
                            <option value="published" @selected($status === 'published')>Published</option>
                            <option value="scheduled" @selected($status === 'scheduled')>Scheduled</option>
                            <option value="draft" @selected($status === 'draft')>Draft</option>
                        </select>
                    </div>
                    <button type="submit" class="inline-flex h-[58px] items-center justify-center rounded-[18px] border border-white/10 bg-white/[0.05] px-5 text-[14px] font-medium text-white/85 transition hover:bg-white/[0.09]">
                        Filter
                    </button>
                    @if ($search !== '' || $status !== '')
                        <a href="{{ route('admin.blog-posts.index') }}" class="text-[13px] font-medium text-[#8e95ff] hover:underline">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="p-5 sm:p-7">
                @if ($posts->isEmpty())
                    <div class="rounded-[26px] border border-dashed border-white/10 bg-white/[0.02] px-6 py-20 text-center sm:px-10">
                        <h3 class="text-[22px] font-semibold text-white">No blog posts found</h3>
                        <p class="mx-auto mt-3 max-w-[460px] text-[15px] leading-[1.7] text-white/55">
                            {{ $search !== '' || $status !== '' ? 'Try adjusting your search query or status filter.' : 'Create your first article to publish technical notes, guides, and project insights on your profile.' }}
                        </p>
                        <a href="{{ route('admin.blog-posts.create') }}" class="mt-7 inline-flex h-[48px] items-center justify-center rounded-[16px] border border-white/10 bg-white/[0.04] px-5 text-[14px] font-medium text-white transition hover:bg-white/[0.08]">
                            Create First Post
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto rounded-[22px] border border-white/6 bg-white/[0.02]">
                        <table class="w-full min-w-[780px] text-left text-[14px]">
                            <thead class="border-b border-white/6 bg-white/[0.03] text-[12px] font-semibold uppercase tracking-[0.14em] text-white/60">
                                <tr>
                                    <th class="px-5 py-4">Post</th>
                                    <th class="px-4 py-4">Categories</th>
                                    <th class="px-4 py-4">Status</th>
                                    <th class="px-4 py-4">Published</th>
                                    <th class="px-4 py-4">Updated</th>
                                    <th class="px-5 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/6">
                                @foreach ($posts as $post)
                                    <tr class="transition hover:bg-white/[0.02]">
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-3.5">
                                                @if ($post->featured_image_url)
                                                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="h-12 w-18 shrink-0 rounded-[10px] object-cover">
                                                @else
                                                    <div class="flex h-12 w-18 shrink-0 items-center justify-center rounded-[10px] border border-white/8 bg-white/[0.03] text-white/40">
                                                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                            <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.6"/>
                                                            <path d="m7 14 3-3 3 3 4-4 2 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>
                                                    </div>
                                                @endif
                                                <div class="min-w-0">
                                                    <a href="{{ route('admin.blog-posts.edit', $post) }}" class="block max-w-[320px] truncate font-semibold text-white transition hover:text-[#8e95ff]">
                                                        {{ $post->title }}
                                                    </a>
                                                    <p class="mt-0.5 truncate text-[12px] text-white/48">/blog/{{ $post->slug }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4">
                                            @if ($post->categories->isNotEmpty())
                                                <div class="flex flex-wrap gap-1.5">
                                                    @foreach ($post->categories as $category)
                                                        <span class="rounded-full border border-white/8 bg-white/[0.04] px-2.5 py-0.5 text-[12px] text-white/75">{{ $category->name }}</span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-white/40">—</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4">
                                            @php($effectiveStatus = $post->effectiveStatus())
                                            <span class="{{ match ($effectiveStatus) {
                                                'published' => 'bg-[#173922] text-[#79df99]',
                                                'scheduled' => 'border border-[#f59e0b]/35 bg-[#3a2a12] text-[#fbbf24]',
                                                default => 'border border-white/10 bg-white/[0.04] text-white/65',
                                            } }} inline-flex rounded-full px-3 py-1 text-[12px] font-medium">
                                                {{ match ($effectiveStatus) {
                                                    'published' => 'Published',
                                                    'scheduled' => 'Scheduled',
                                                    default => 'Draft',
                                                } }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-4 text-white/62">
                                            {{ $post->published_at ? $post->published_at->format('d M Y, h:i A') : '—' }}
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-4 text-white/62">
                                            {{ $post->updated_at->format('d M Y') }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-right">
                                            <div class="inline-flex items-center gap-2">
                                                @if ($post->isLive())
                                                    <a
                                                        href="{{ route('blog.show', $post->slug) }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        title="View live post"
                                                        aria-label="View {{ $post->title }}"
                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/70 transition hover:bg-white/[0.09] hover:text-white"
                                                    >
                                                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                            <path d="M14 4h6v6M10 14 20 4M19 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>
                                                    </a>
                                                @endif
                                                <a
                                                    href="{{ route('admin.blog-posts.edit', $post) }}"
                                                    title="Edit post"
                                                    aria-label="Edit {{ $post->title }}"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/75 transition hover:bg-white/[0.09] hover:text-white"
                                                >
                                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <path d="M4 20h4l9.5-9.5a2.121 2.121 0 1 0-3-3L5.5 17v3Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="m13.5 6.5 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </a>
                                                <form method="POST" action="{{ route('admin.blog-posts.destroy', $post) }}" onsubmit="return confirm('Delete this blog post permanently?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        title="Delete post"
                                                        aria-label="Delete {{ $post->title }}"
                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/60 transition hover:border-[#ff8a8a]/40 hover:bg-[#3b2a2a] hover:text-[#ff9a9a]"
                                                    >
                                                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                            <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($posts->hasPages())
                        <div class="mt-5">
                            {{ $posts->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </section>
    </div>
</x-layouts.admin>
