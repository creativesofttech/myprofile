<x-layouts.admin title="Experience" subtitle="Manage your company experience timeline" current="experience" mobileCurrent="experience" :user="$user">
    <div class="space-y-6">
        <section class="rounded-[30px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.28)]">
            <div class="flex flex-col gap-5 border-b border-white/6 px-5 py-5 sm:px-7 sm:py-6 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <h2 class="text-[26px] font-semibold text-white">Experience Dashboard</h2>
                    <p class="mt-2 text-[15px] text-white/58">Review the companies, designations, timelines, and compensation details from your work history.</p>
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
                            <article class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 shadow-[0_20px_45px_rgba(3,8,20,0.2)]">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <h3 class="truncate text-[22px] font-semibold text-white">{{ $experience->company_name }}</h3>
                                        <p class="mt-2 text-[14px] text-white/55">{{ $experience->designation }}</p>
                                    </div>
                                    <span class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 text-[12px] text-white/72">
                                        {{ $experience->city }}, {{ $experience->state }}
                                    </span>
                                </div>
                                <div class="mt-5 space-y-3 text-[14px] text-white/66">
                                    <p>
                                        {{ $experience->worked_from_month }} {{ $experience->worked_from_year }}
                                        -
                                        {{ $experience->is_present ? 'Present' : $experience->worked_to_month . ' ' . $experience->worked_to_year }}
                                    </p>
                                    <p class="line-clamp-3 leading-[1.7]">{{ $experience->roles_and_responsibilities }}</p>
                                    <p class="font-medium text-white/82">CTC: {{ $experience->ctc }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-layouts.admin>
