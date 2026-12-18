<x-layouts.admin title="Experience" subtitle="Manage your company experience timeline" current="experience" mobileCurrent="experience" :user="$user">
    <div class="space-y-6">
        <section class="rounded-[30px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.28)]">
            <div class="flex flex-col gap-5 border-b border-white/6 px-5 py-5 sm:px-7 sm:py-6 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <h2 class="text-[26px] font-semibold text-white">Experience Dashboard</h2>
                    <p class="mt-2 text-[15px] text-white/58">Review companies, designations, timelines, full descriptions, and 1-page resume preferences.</p>
                </div>
                <div class="flex items-center gap-3">
                    @if (session('status'))
                        <div class="inline-flex rounded-full border border-[#2b8f52]/40 bg-[#173922] px-4 py-2 text-[14px] text-[#79df99]">
                            {{ session('status') }}
                        </div>
                    @endif
                    <a href="{{ route('admin.experiences.create') }}" class="inline-flex h-[54px] items-center justify-center rounded-[18px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-6 text-[15px] font-medium text-white shadow-[0_18px_30px_rgba(90,86,255,0.22)] transition hover:brightness-110">
                        Add Experience
                    </a>
                </div>
            </div>

            <div class="p-5 sm:p-7">
                @if ($experiences->isEmpty())
                    <div class="rounded-[26px] border border-dashed border-white/10 bg-white/[0.02] px-6 py-24 text-center sm:px-10 sm:py-28">
                        <h3 class="text-[22px] font-semibold text-white">No experience added yet</h3>
                        <p class="mx-auto mt-5 max-w-[520px] text-[15px] leading-[1.7] text-white/55">Add your first company experience to build the career timeline shown across the admin area and public portfolio.</p>
                        <a href="{{ route('admin.experiences.create') }}" class="mt-8 inline-flex h-[50px] items-center justify-center rounded-[16px] border border-white/10 bg-white/[0.04] px-5 text-[14px] font-medium text-white transition hover:bg-white/[0.08]">
                            Create First Experience
                        </a>
                    </div>
                @else
                    <div class="grid gap-6 md:grid-cols-2 2xl:grid-cols-3">
                        @foreach ($experiences as $experience)
                            <article class="flex flex-col justify-between rounded-[26px] border border-white/6 bg-white/[0.03] p-5 shadow-[0_20px_45px_rgba(3,8,20,0.2)]">
                                <div>
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="min-w-0">
                                            <h3 class="truncate text-[21px] font-semibold text-white">{{ $experience->company_name }}</h3>
                                            <p class="mt-1.5 text-[14px] text-[#98a2ff]">{{ $experience->designation }}</p>
                                        </div>
                                        <div class="flex shrink-0 items-center gap-2">
                                            <a
                                                href="{{ route('admin.experiences.edit', $experience) }}"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/70 transition hover:bg-white/[0.08] hover:text-white"
                                                aria-label="Edit {{ $experience->company_name }}"
                                            >
                                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                    <path d="M4 20h4l9.5-9.5a2.121 2.121 0 1 0-3-3L5.5 17v3Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="m13.5 6.5 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                            <form method="POST" action="{{ route('admin.experiences.destroy', $experience) }}" onsubmit="return confirm('Delete this experience entry?');">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/60 transition hover:border-[#ff8a8a]/40 hover:bg-[#3b2a2a] hover:text-[#ff9a9a]"
                                                    aria-label="Delete {{ $experience->company_name }}"
                                                >
                                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="mt-4 flex flex-wrap items-center gap-2">
                                        <span class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-[12px] text-white/78">
                                            {{ $experience->formattedPeriod() }}
                                        </span>
                                        @if ($experience->formattedLocation())
                                            <span class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-[12px] text-white/68">
                                                {{ $experience->formattedLocation() }}
                                            </span>
                                        @endif
                                        <span class="{{ $experience->is_active ? 'bg-[#173922] text-[#79df99]' : 'bg-[#3b2a2a] text-[#ff9a9a]' }} rounded-full px-3 py-1 text-[12px] font-medium">
                                            {{ $experience->is_active ? 'Active' : 'Hidden' }}
                                        </span>
                                        <span class="{{ $experience->show_description_on_resume ? 'border-[#5d66ff]/35 bg-[#232a5c] text-[#a3abff]' : 'border-white/10 bg-white/[0.03] text-white/55' }} rounded-full border px-3 py-1 text-[12px] font-medium">
                                            {{ $experience->show_description_on_resume ? 'Resume: Full' : 'Resume: Compact' }}
                                        </span>
                                    </div>

                                    <div class="mt-4 text-[14px] leading-[1.7] text-white/66">
                                        @if ($experience->roles_and_responsibilities)
                                            <div class="line-clamp-4 space-y-1.5 [&_li]:ml-4 [&_li]:list-disc [&_ol]:ml-4 [&_ol]:list-decimal">
                                                {!! strip_tags($experience->roles_and_responsibilities, '<p><br><ul><ol><li><strong><em><b><i><u><a>') !!}
                                            </div>
                                        @else
                                            <div class="rounded-[14px] border border-dashed border-white/10 bg-white/[0.02] px-3.5 py-3 text-[13px] text-white/48">
                                                No job description added yet.
                                                <a href="{{ route('admin.experiences.edit', $experience) }}" class="ml-1 font-medium text-[#8a93ff] hover:underline">Add description →</a>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                @if ($experience->ctc)
                                    <p class="mt-4 border-t border-white/6 pt-3 text-[13px] font-medium text-white/82">CTC: {{ $experience->ctc }}</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-layouts.admin>
