@php
    $navCurrent = $kind === 'categories' ? 'blog-categories' : 'blog-tags';
@endphp

<x-layouts.admin :title="'Blog ' . $plural" :subtitle="'Organize posts by ' . strtolower($plural) . ' with auto-generated slugs'" :current="$navCurrent" mobileCurrent="blog" :user="$user">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.blog-posts.index') }}" class="inline-flex h-[42px] items-center justify-center rounded-[14px] border border-white/10 bg-white/[0.04] px-4 text-[13px] font-medium text-white/85 transition hover:bg-white/[0.08]">
                    All Posts
                </a>
                <a href="{{ route('admin.blog-categories.index') }}" class="{{ $kind === 'categories' ? 'bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] text-white' : 'border border-white/10 bg-white/[0.04] text-white/80 hover:bg-white/[0.08]' }} inline-flex h-[42px] items-center justify-center rounded-[14px] px-4 text-[13px] font-medium transition">
                    Categories
                </a>
                <a href="{{ route('admin.blog-tags.index') }}" class="{{ $kind === 'tags' ? 'bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] text-white' : 'border border-white/10 bg-white/[0.04] text-white/80 hover:bg-white/[0.08]' }} inline-flex h-[42px] items-center justify-center rounded-[14px] px-4 text-[13px] font-medium transition">
                    Tags
                </a>
            </div>

            @if (session('status'))
                <div class="inline-flex rounded-full border border-[#2b8f52]/40 bg-[#173922] px-4 py-2 text-[14px] text-[#79df99]">
                    {{ session('status') }}
                </div>
            @endif
        </div>

        <div class="grid gap-6 lg:grid-cols-[340px_minmax(0,1fr)]">
            <section class="self-start rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] p-5 shadow-[0_24px_50px_rgba(2,8,22,0.24)] sm:p-6">
                <h2 class="text-[19px] font-semibold text-white">Add {{ $singular }}</h2>
                <p class="mt-1 text-[13px] text-white/55">Slugs are generated automatically from the {{ strtolower($singular) }} name.</p>

                <form method="POST" action="{{ route("{$routePrefix}.store") }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="taxonomy-name" class="mb-2 block text-[14px] font-medium text-white/85">{{ $singular }} Name *</label>
                        <input
                            id="taxonomy-name"
                            type="text"
                            name="name"
                            maxlength="120"
                            required
                            value="{{ old('name') }}"
                            placeholder="{{ $singular }} name"
                            class="h-[48px] w-full rounded-[14px] border border-white/8 bg-white/[0.04] px-4 text-[14px] text-white outline-none transition placeholder:text-white/35 focus:border-[#5d66ff]"
                        >
                        @error('name')
                            <p class="mt-1.5 text-[13px] text-[#ff9a9a]">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="inline-flex h-[46px] w-full items-center justify-center rounded-[14px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-5 text-[14px] font-medium text-white shadow-[0_14px_24px_rgba(90,86,255,0.22)] transition hover:brightness-110">
                        Add {{ $singular }}
                    </button>
                </form>
            </section>

            <section class="overflow-hidden rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_24px_50px_rgba(2,8,22,0.24)]">
                <div class="border-b border-white/6 px-5 py-4">
                    <form method="GET" action="{{ route("{$routePrefix}.index") }}" class="flex flex-wrap items-center gap-3">
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search {{ strtolower($plural) }}..."
                            class="h-[44px] w-full max-w-xs rounded-[14px] border border-white/8 bg-white/[0.04] px-4 text-[14px] text-white outline-none transition placeholder:text-white/38 focus:border-[#5d66ff]"
                        >
                        <button type="submit" class="inline-flex h-[44px] items-center justify-center rounded-[14px] border border-white/10 bg-white/[0.05] px-4 text-[14px] font-medium text-white/85 transition hover:bg-white/[0.09]">
                            Search
                        </button>
                        @if ($search !== '')
                            <a href="{{ route("{$routePrefix}.index") }}" class="text-[13px] font-medium text-[#8e95ff] hover:underline">Reset</a>
                        @endif
                    </form>
                </div>

                @if ($items->isEmpty())
                    <div class="px-6 py-16 text-center text-[15px] text-white/55">
                        No {{ strtolower($plural) }} found yet.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[520px] text-left text-[14px]">
                            <thead class="border-b border-white/6 bg-white/[0.03] text-[12px] font-semibold uppercase tracking-[0.14em] text-white/60">
                                <tr>
                                    <th class="px-5 py-3.5">Name</th>
                                    <th class="px-4 py-3.5">Slug</th>
                                    <th class="px-4 py-3.5">Posts</th>
                                    <th class="px-5 py-3.5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/6">
                                @foreach ($items as $item)
                                    <tr class="transition hover:bg-white/[0.02]" data-taxonomy-row="{{ $item->id }}">
                                        <td class="px-5 py-3.5">
                                            <span data-row-label class="font-medium text-white">{{ $item->name }}</span>
                                            <form method="POST" action="{{ route("{$routePrefix}.update", $item->id) }}" data-row-edit-form class="hidden items-center gap-2">
                                                @csrf
                                                @method('PUT')
                                                <input
                                                    type="text"
                                                    name="name"
                                                    value="{{ $item->name }}"
                                                    maxlength="120"
                                                    required
                                                    class="h-[38px] w-full max-w-[220px] rounded-[10px] border border-white/10 bg-white/[0.05] px-3 text-[13px] text-white outline-none focus:border-[#5d66ff]"
                                                >
                                                <button type="submit" title="Save" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#5d66ff] text-white">
                                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <path d="m5 12 4.5 4.5L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </button>
                                                <button type="button" data-row-cancel title="Cancel" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/70">
                                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <path d="M18 6 6 18M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="px-4 py-3.5 text-[13px] text-white/55">{{ $item->slug }}</td>
                                        <td class="px-4 py-3.5">
                                            <span class="rounded-full border border-white/8 bg-white/[0.04] px-2.5 py-0.5 text-[12px] text-white/80">{{ $item->posts_count }}</span>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                            <div class="inline-flex items-center gap-2">
                                                <button
                                                    type="button"
                                                    data-row-edit
                                                    aria-label="Rename {{ $item->name }}"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/75 transition hover:bg-white/[0.09] hover:text-white"
                                                >
                                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <path d="M4 20h4l9.5-9.5a2.121 2.121 0 1 0-3-3L5.5 17v3Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="m13.5 6.5 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </button>
                                                <form method="POST" action="{{ route("{$routePrefix}.destroy", $item->id) }}" onsubmit="return confirm('Delete {{ strtolower($singular) }} “{{ addslashes($item->name) }}”? It will be removed from {{ $item->posts_count }} post(s).');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        aria-label="Delete {{ $item->name }}"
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
                @endif
            </section>
        </div>
    </div>

    <script>
        (() => {
            document.querySelectorAll('[data-taxonomy-row]').forEach((row) => {
                const label = row.querySelector('[data-row-label]');
                const form = row.querySelector('[data-row-edit-form]');
                const editBtn = row.querySelector('[data-row-edit]');
                const cancelBtn = row.querySelector('[data-row-cancel]');

                editBtn?.addEventListener('click', () => {
                    label?.classList.add('hidden');
                    form?.classList.remove('hidden');
                    form?.classList.add('flex');
                    form?.querySelector('input[name="name"]')?.focus();
                });

                cancelBtn?.addEventListener('click', () => {
                    form?.classList.add('hidden');
                    form?.classList.remove('flex');
                    label?.classList.remove('hidden');
                });
            });
        })();
    </script>
</x-layouts.admin>
