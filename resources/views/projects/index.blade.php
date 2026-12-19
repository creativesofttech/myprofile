<x-layouts.admin title="Projects" subtitle="Manage your featured work and client portfolio" current="projects" mobileCurrent="projects" :user="$user">
    <div class="space-y-6">
        <section class="rounded-[30px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.28)]">
            <div class="flex flex-col gap-5 border-b border-white/6 px-5 py-5 sm:px-7 sm:py-6 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <h2 class="text-[26px] font-semibold text-white">Projects Dashboard</h2>
                    <p class="mt-2 text-[15px] text-white/58">Review project cards, status, client branding, and your featured portfolio entries.</p>
                </div>
                <div class="flex items-center gap-3">
                    @if (session('status'))
                        <div class="inline-flex rounded-full border border-[#2b8f52]/40 bg-[#173922] px-4 py-2 text-[14px] text-[#79df99]">
                            {{ session('status') }}
                        </div>
                    @endif
                    <a href="{{ route('admin.projects.create') }}" class="inline-flex h-[54px] items-center justify-center rounded-[18px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-6 text-[15px] font-medium text-white shadow-[0_18px_30px_rgba(90,86,255,0.22)] transition hover:brightness-110">
                        Add New Project
                    </a>
                </div>
            </div>

            <div class="p-5 sm:p-7">
                @if ($projects->isEmpty())
                    <div class="rounded-[26px] border border-dashed border-white/10 bg-white/[0.02] px-6 py-24 text-center sm:px-10 sm:py-28">
                        <h3 class="text-[22px] font-semibold text-white">No projects yet</h3>
                        <p class="mx-auto mt-5 max-w-[460px] text-[15px] leading-[1.7] text-white/55">Create your first project to start showcasing featured work, client relationships, and technology stacks across the portfolio.</p>
                        <a href="{{ route('admin.projects.create') }}" class="mt-8 inline-flex h-[50px] items-center justify-center rounded-[16px] border border-white/10 bg-white/[0.04] px-5 text-[14px] font-medium text-white transition hover:bg-white/[0.08]">
                            Create First Project
                        </a>
                    </div>
                @else
                    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                        @foreach ($projects as $project)
                            <article class="overflow-hidden rounded-[22px] border border-white/6 bg-white/[0.03] shadow-[0_20px_45px_rgba(3,8,20,0.2)]">
                                <div class="aspect-[16/10] bg-[#131b33]">
                                    <img src="{{ asset('storage/' . $project->featured_image_path) }}" alt="{{ $project->project_title }}" class="h-full w-full object-cover object-top">
                                </div>
                                <div class="space-y-3.5 p-4">
                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2">
                                                <h3 class="truncate text-[18px] font-semibold text-white">{{ $project->project_title }}</h3>
                                                <a
                                                    href="{{ route('admin.projects.edit', $project) }}"
                                                    class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/70 transition hover:bg-white/[0.08] hover:text-white"
                                                    aria-label="Edit {{ $project->project_title }}"
                                                >
                                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <path d="M4 20h4l9.5-9.5a2.121 2.121 0 1 0-3-3L5.5 17v3Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="m13.5 6.5 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </a>
                                            </div>
                                            <div class="mt-2 flex items-center gap-2.5">
                                                @if ($project->client_logo_path)
                                                    <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-white/8 bg-[#121a31] p-1">
                                                        <img src="{{ asset('storage/' . $project->client_logo_path) }}" alt="{{ $project->client }}" class="h-full w-full rounded-full object-contain">
                                                    </div>
                                                @endif
                                                <p class="truncate text-[13px] text-white/58">{{ $project->client }}</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            @if ($project->category)
                                                <span class="inline-flex rounded-full border border-white/10 bg-white/[0.05] px-2.5 py-1 text-[11px] font-medium text-white/80">
                                                    {{ $project->category }}
                                                </span>
                                            @endif
                                            @if ($project->featured)
                                                <span class="inline-flex rounded-full border border-[#5d66ff]/35 bg-[#232a5c] px-2.5 py-1 text-[11px] font-medium text-[#a3abff]">
                                                    Featured
                                                </span>
                                            @endif
                                            <span class="{{ $project->is_active ? 'bg-[#173922] text-[#79df99]' : 'bg-[#3b2a2a] text-[#ff9a9a]' }} inline-flex shrink-0 rounded-full px-2.5 py-1 text-[11px] font-medium">
                                                {{ $project->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                    </div>

                                    @if ($project->url)
                                        <a href="{{ $project->url }}" target="_blank" class="block truncate text-[13px] text-[#7a72ff] underline-offset-4 hover:underline">
                                            {{ $project->url }}
                                        </a>
                                    @endif

                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ((array) $project->tech_stack as $tech)
                                            <span class="rounded-full border border-white/8 bg-white/[0.04] px-2.5 py-1 text-[11px] text-white/78">{{ $tech }}</span>
                                        @endforeach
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
