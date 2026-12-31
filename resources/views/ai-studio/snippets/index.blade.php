<x-layouts.admin title="AI Dev Snippets" subtitle="Reusable AI-crafted code blocks and prompts for developers" current="ai-code-snippets" mobileCurrent="ai-studio" :user="$user">
    <div class="space-y-6">
        <section class="rounded-[30px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.28)]">
            <div class="flex flex-col gap-5 border-b border-white/6 px-5 py-5 sm:px-7 sm:py-6 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <h2 class="text-[26px] font-semibold text-white">AI Dev Snippets &amp; Prompts</h2>
                    <p class="mt-2 text-[15px] text-white/58">Share ready-to-copy Laravel, Vue, Node.js, and structured prompt patterns with developers.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    @if (session('status'))
                        <div class="inline-flex rounded-full border border-[#2b8f52]/40 bg-[#173922] px-4 py-2 text-[14px] text-[#79df99]">
                            {{ session('status') }}
                        </div>
                    @endif
                    <a href="{{ route('admin.ai-social-posts.index') }}" class="inline-flex h-[48px] items-center justify-center rounded-[16px] border border-white/10 bg-white/[0.04] px-4 text-[14px] font-medium text-white/85 transition hover:bg-white/[0.08]">
                        Social Creatives
                    </a>
                    <a href="{{ route('admin.ai-code-snippets.create') }}" class="inline-flex h-[48px] items-center justify-center gap-2 rounded-[16px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-5 text-[14px] font-medium text-white shadow-[0_18px_30px_rgba(90,86,255,0.22)] transition hover:brightness-110">
                        <svg viewBox="0 0 24 24" class="h-4.5 w-4.5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span>Add Snippet</span>
                    </a>
                </div>
            </div>

            <div class="p-5 sm:p-7">
                @if ($snippets->isEmpty())
                    <div class="rounded-[26px] border border-dashed border-white/10 bg-white/[0.02] px-6 py-20 text-center sm:px-10">
                        <h3 class="text-[22px] font-semibold text-white">No AI code snippets yet</h3>
                        <p class="mx-auto mt-3 max-w-[460px] text-[15px] leading-[1.7] text-white/55">Add reusable code helpers, JSON prompt contracts, and Vue/Laravel components for developers to copy from AI Studio.</p>
                        <a href="{{ route('admin.ai-code-snippets.create') }}" class="mt-7 inline-flex h-[48px] items-center justify-center rounded-[16px] border border-white/10 bg-white/[0.04] px-5 text-[14px] font-medium text-white transition hover:bg-white/[0.08]">
                            Create First Snippet
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto rounded-[22px] border border-white/6 bg-white/[0.02]">
                        <table class="w-full min-w-[740px] text-left text-[14px]">
                            <thead class="border-b border-white/6 bg-white/[0.03] text-[12px] font-semibold uppercase tracking-[0.14em] text-white/60">
                                <tr>
                                    <th class="px-5 py-4">Snippet</th>
                                    <th class="px-4 py-4">Category</th>
                                    <th class="px-4 py-4">Language</th>
                                    <th class="px-4 py-4">Status</th>
                                    <th class="px-5 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/6">
                                @foreach ($snippets as $snippet)
                                    <tr class="transition hover:bg-white/[0.02]">
                                        <td class="px-5 py-4">
                                            <a href="{{ route('admin.ai-code-snippets.edit', $snippet) }}" class="font-semibold text-white transition hover:text-[#8e95ff]">
                                                {{ $snippet->title }}
                                            </a>
                                            <p class="mt-1 max-w-[420px] truncate text-[12px] text-white/55">{{ $snippet->summary }}</p>
                                        </td>
                                        <td class="px-4 py-4">
                                            <span class="rounded-full border border-white/10 bg-white/[0.04] px-2.5 py-0.5 text-[12px] text-white/75">{{ $snippet->category }}</span>
                                        </td>
                                        <td class="px-4 py-4 uppercase text-[12px] font-medium text-[#8e95ff]">{{ $snippet->language }}</td>
                                        <td class="px-4 py-4">
                                            <span class="{{ $snippet->is_active ? 'bg-[#173922] text-[#79df99]' : 'bg-[#3b2a2a] text-[#ff9a9a]' }} rounded-full px-3 py-1 text-[12px] font-medium">
                                                {{ $snippet->is_active ? 'Active' : 'Hidden' }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-right">
                                            <div class="inline-flex items-center gap-2">
                                                <a
                                                    href="{{ route('admin.ai-code-snippets.edit', $snippet) }}"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/75 transition hover:bg-white/[0.09] hover:text-white"
                                                    aria-label="Edit {{ $snippet->title }}"
                                                >
                                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <path d="M4 20h4l9.5-9.5a2.121 2.121 0 1 0-3-3L5.5 17v3Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="m13.5 6.5 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </a>
                                                <form method="POST" action="{{ route('admin.ai-code-snippets.destroy', $snippet) }}" onsubmit="return confirm('Delete this AI snippet?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/60 transition hover:border-[#ff8a8a]/40 hover:bg-[#3b2a2a] hover:text-[#ff9a9a]"
                                                        aria-label="Delete {{ $snippet->title }}"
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
            </div>
        </section>
    </div>
</x-layouts.admin>
