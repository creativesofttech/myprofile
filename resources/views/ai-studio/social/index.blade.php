<x-layouts.admin title="AI Social Creatives" subtitle="Showcase Instagram client posts created with AI" current="ai-social-posts" mobileCurrent="ai-studio" :user="$user">
    <div class="space-y-6">
        <section class="rounded-[30px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.28)]">
            <div class="flex flex-col gap-5 border-b border-white/6 px-5 py-5 sm:px-7 sm:py-6 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <h2 class="text-[26px] font-semibold text-white">AI Social Creatives</h2>
                    <p class="mt-2 text-[15px] text-white/58">Manage Instagram creatives generated for clients, along with prompts, handles, and post links.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    @if (session('status'))
                        <div class="inline-flex rounded-full border border-[#2b8f52]/40 bg-[#173922] px-4 py-2 text-[14px] text-[#79df99]">
                            {{ session('status') }}
                        </div>
                    @endif
                    <a href="{{ route('admin.ai-code-snippets.index') }}" class="inline-flex h-[48px] items-center justify-center rounded-[16px] border border-white/10 bg-white/[0.04] px-4 text-[14px] font-medium text-white/85 transition hover:bg-white/[0.08]">
                        Dev Snippets
                    </a>
                    <a href="{{ route('admin.ai-social-posts.create') }}" class="inline-flex h-[48px] items-center justify-center gap-2 rounded-[16px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-5 text-[14px] font-medium text-white shadow-[0_18px_30px_rgba(90,86,255,0.22)] transition hover:brightness-110">
                        <svg viewBox="0 0 24 24" class="h-4.5 w-4.5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span>Add Creative</span>
                    </a>
                </div>
            </div>

            <div class="p-5 sm:p-7">
                @if ($posts->isEmpty())
                    <div class="rounded-[26px] border border-dashed border-white/10 bg-white/[0.02] px-6 py-20 text-center sm:px-10">
                        <h3 class="text-[22px] font-semibold text-white">No AI social creatives yet</h3>
                        <p class="mx-auto mt-3 max-w-[460px] text-[15px] leading-[1.7] text-white/55">Add your first AI-generated client Instagram post with @username credit, live link, and creative prompt notes.</p>
                        <a href="{{ route('admin.ai-social-posts.create') }}" class="mt-7 inline-flex h-[48px] items-center justify-center rounded-[16px] border border-white/10 bg-white/[0.04] px-5 text-[14px] font-medium text-white transition hover:bg-white/[0.08]">
                            Create First Creative
                        </a>
                    </div>
                @else
                    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                        @foreach ($posts as $post)
                            <article class="overflow-hidden rounded-[22px] border border-white/6 bg-white/[0.03] shadow-[0_20px_45px_rgba(3,8,20,0.2)]">
                                <div class="aspect-[4/5] bg-[#131b33]">
                                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="h-full w-full object-cover">
                                </div>
                                <div class="space-y-3 p-4">
                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                        <div class="min-w-0 flex-1">
                                            <h3 class="truncate text-[17px] font-semibold text-white">{{ $post->title }}</h3>
                                            <p class="mt-1 truncate text-[13px] text-white/60">{{ $post->client_name }} · {{ $post->formattedHandle() }}</p>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="rounded-full border border-white/10 bg-white/[0.05] px-2.5 py-0.5 text-[11px] font-medium text-white/80">{{ $post->post_type }}</span>
                                            <span class="{{ $post->is_active ? 'bg-[#173922] text-[#79df99]' : 'bg-[#3b2a2a] text-[#ff9a9a]' }} rounded-full px-2.5 py-0.5 text-[11px] font-medium">
                                                {{ $post->is_active ? 'Active' : 'Hidden' }}
                                            </span>
                                        </div>
                                    </div>

                                    @if (! empty($post->tools_used))
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach ($post->tools_used as $tool)
                                                <span class="rounded-full border border-white/8 bg-white/[0.04] px-2.5 py-0.5 text-[11px] text-white/70">{{ $tool }}</span>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="flex items-center justify-between gap-2 border-t border-white/6 pt-3">
                                        <a href="{{ $post->instagram_url }}" target="_blank" rel="noopener noreferrer" class="truncate text-[13px] font-medium text-[#8e95ff] hover:underline">
                                            Instagram ↗
                                        </a>
                                        <div class="flex items-center gap-2">
                                            <a
                                                href="{{ route('admin.ai-social-posts.edit', $post) }}"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/75 transition hover:bg-white/[0.09] hover:text-white"
                                                aria-label="Edit {{ $post->title }}"
                                            >
                                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                    <path d="M4 20h4l9.5-9.5a2.121 2.121 0 1 0-3-3L5.5 17v3Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="m13.5 6.5 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                            <form method="POST" action="{{ route('admin.ai-social-posts.destroy', $post) }}" onsubmit="return confirm('Delete this AI social creative?');">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/60 transition hover:border-[#ff8a8a]/40 hover:bg-[#3b2a2a] hover:text-[#ff9a9a]"
                                                    aria-label="Delete {{ $post->title }}"
                                                >
                                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-layouts.admin>
