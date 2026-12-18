<x-layouts.admin title="Dashboard" :subtitle="$welcomeSubtitle" current="dashboard" mobileCurrent="about" :user="$user">
    <div class="space-y-5">
        <section class="grid grid-cols-2 gap-4 sm:gap-5 xl:grid-cols-4">
            @foreach ($cards as $card)
                <article class="flex h-full flex-col rounded-[24px] border border-white/6 bg-[linear-gradient(180deg,rgba(22,30,52,0.95)_0%,rgba(18,24,43,0.95)_100%)] p-4 shadow-[0_20px_45px_rgba(3,8,20,0.3)] sm:p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-4">
                            <div class="{{ $card['tone'] }} flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-full text-white shadow-[0_14px_30px_rgba(92,91,255,0.12)] sm:h-[70px] sm:w-[70px]">
                                @if ($card['icon'] === 'folder')
                                    <svg viewBox="0 0 24 24" class="h-6 w-6 sm:h-8 sm:w-8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                    </svg>
                                @elseif ($card['icon'] === 'briefcase')
                                    <svg viewBox="0 0 24 24" class="h-6 w-6 sm:h-8 sm:w-8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <rect x="3.5" y="6.5" width="17" height="13" rx="2.2" stroke="currentColor" stroke-width="1.8"/>
                                        <path d="M9 6.5v-1A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5v1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                        <path d="M3.5 11.5h17" stroke="currentColor" stroke-width="1.8"/>
                                    </svg>
                                @elseif ($card['icon'] === 'mail')
                                    <svg viewBox="0 0 24 24" class="h-6 w-6 sm:h-8 sm:w-8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <rect x="3.5" y="5.5" width="17" height="13" rx="2.2" fill="white" fill-opacity="0.98"/>
                                        <path d="m5 7 7 5 7-5" stroke="#2d7b4a" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                @else
                                    <svg viewBox="0 0 24 24" class="h-6 w-6 text-[#ffd06b] sm:h-8 sm:w-8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M7 3.5h7l4 4V20a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 20V5A1.5 1.5 0 0 1 7.5 3.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                        <path d="M14 3.5V8h4M9 12h6M9 16h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-[14px] text-white/78 sm:text-[16px]">{{ $card['label'] }}</p>
                                <div class="mt-2 text-[32px] font-semibold leading-none text-white sm:text-[42px]">{{ $card['value'] }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-auto pt-4 sm:pt-5">
                        @if ($card['accent'])
                            <p class="text-[13px] text-[#4cd474] sm:text-[15px]">
                                <span class="font-medium">{{ $card['accent'] }}</span>
                                <span class="text-white/55">{{ ' ' . $card['note'] }}</span>
                            </p>
                        @else
                            <p class="text-[13px] text-white/55 sm:text-[15px]">{{ $card['note'] }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>

        <section class="grid gap-5 xl:items-stretch xl:grid-cols-[minmax(0,1fr)_480px]">
            <div class="space-y-5">
                <section class="h-full rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(18,24,43,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.3)]">
                    <div class="flex items-center justify-between gap-4 border-b border-white/6 px-4 py-4 sm:px-6 sm:py-5">
                        <div class="flex items-center gap-3">
                            <svg viewBox="0 0 24 24" class="h-5 w-5 text-[#6c63ff]" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M4 17V9m4 8V7m4 10V11m4 6V5m4 12v-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                            <h2 class="text-[16px] font-semibold text-white">Profile Views</h2>
                        </div>

                        <form method="GET" action="{{ route('dashboard') }}" class="w-[168px]">
                            <select
                                name="range"
                                aria-label="Profile views date range"
                                data-custom-select
                                onchange="this.form.submit()"
                                class="h-[42px] w-full rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[14px] text-white"
                            >
                                @foreach ($ranges as $key => $label)
                                    <option value="{{ $key }}" @selected($analytics['range'] === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    <div class="px-4 py-4 sm:px-6 sm:py-6">
                        <div class="relative h-[240px] rounded-[22px] bg-[linear-gradient(180deg,rgba(255,255,255,0.01)_0%,rgba(255,255,255,0.02)_100%)] p-3 sm:h-[290px] sm:p-5">
                            <canvas
                                id="profile-views-chart"
                                data-labels="{{ json_encode($analytics['labels']) }}"
                                data-values="{{ json_encode($analytics['values']) }}"
                                class="relative z-10 h-full w-full"
                            ></canvas>
                        </div>

                        <div class="mt-4 grid gap-3 rounded-[20px] bg-white/[0.03] p-4 sm:mt-5 sm:gap-4 sm:p-5 md:grid-cols-3">
                            <div class="flex items-center gap-4">
                                <div class="flex h-[46px] w-[46px] items-center justify-center rounded-[14px] bg-[#2e2956] text-[#6d63ff]">
                                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/></svg>
                                </div>
                                <div>
                                    <div class="text-[16px] font-semibold text-white">{{ number_format($analytics['totalViews']) }}</div>
                                    <div class="text-[14px] text-white/55">Total Views</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 md:border-x md:border-white/6 md:px-6">
                                <div class="flex h-[46px] w-[46px] items-center justify-center rounded-[14px] bg-[#202d59] text-[#4574ff]">
                                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="10" cy="7" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 4.13a3 3 0 0 1 0 5.74" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                </div>
                                <div>
                                    <div class="text-[16px] font-semibold text-white">{{ number_format($analytics['uniqueVisitors']) }}</div>
                                    <div class="text-[14px] text-white/55">Unique Visitors</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 md:pl-2">
                                <div class="flex h-[46px] w-[46px] items-center justify-center rounded-[14px] bg-[#1f2648] text-[#3b6cff]">
                                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.8"/><path d="M12 8v4l2.5 2.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </div>
                                <div>
                                    <div class="text-[16px] font-semibold text-white">{{ $analytics['avgTimeFormatted'] }}</div>
                                    <div class="text-[14px] text-white/55">Avg. Time</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <section class="h-full self-stretch rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(18,24,43,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.3)]">
                <div class="flex items-center justify-between border-b border-white/6 px-4 py-4 sm:px-6 sm:py-5">
                    <h2 class="text-[16px] font-semibold text-white">Recent Messages</h2>
                    <a href="{{ route('admin.messages.index') }}" class="text-[15px] text-[#6871ff] hover:underline">View All</a>
                </div>

                @if ($recentMessages->isEmpty())
                    <div class="px-6 py-16 text-center text-[15px] text-white/50">
                        No contact messages received yet.
                    </div>
                @else
                    @php($badgeTones = ['from-[#6a54f8] to-[#5863ff]', 'from-[#2866ff] to-[#4e89ff]', 'from-[#44c85e] to-[#2d9b49]', 'from-[#f49b20] to-[#d97b0a]'])
                    <div class="divide-y divide-white/6">
                        @foreach ($recentMessages as $index => $message)
                            <a href="{{ route('admin.messages.index') }}" class="grid gap-3 px-4 py-4 transition hover:bg-white/[0.02] sm:grid-cols-[56px_minmax(0,1fr)_88px_14px] sm:items-center sm:gap-4 sm:px-6 sm:py-5">
                                <div class="flex h-[42px] w-[42px] items-center justify-center rounded-full bg-gradient-to-br {{ $badgeTones[$index % count($badgeTones)] }} text-[19px] font-medium text-white shadow-[0_14px_28px_rgba(5,10,25,0.18)]">
                                    {{ strtoupper(mb_substr($message->full_name, 0, 1)) ?: 'M' }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="truncate text-[15px] font-semibold text-white">{{ $message->full_name }}</h3>
                                    <p class="text-[14px] leading-[1.45] text-white/62 sm:truncate">{{ $message->subject }}</p>
                                </div>
                                <div class="text-[13px] text-white/48 sm:text-right sm:text-[14px]">{{ $message->created_at?->diffForHumans(short: true) }}</div>
                                <div class="hidden justify-end sm:flex">
                                    @if (! $message->is_read)
                                        <span class="h-2.5 w-2.5 rounded-full bg-[#6a63ff]"></span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        </section>

        <section class="grid gap-5 xl:grid-cols-[0.95fr_1.35fr]">
            <section class="rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(18,24,43,0.98)_100%)] p-4 shadow-[0_28px_60px_rgba(2,8,22,0.3)] sm:p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-[16px] font-semibold text-white">Projects Overview</h2>
                    <a href="{{ route('admin.projects.index') }}" class="text-[15px] text-[#6871ff] hover:underline">View All</a>
                </div>
                <div class="mt-6 grid gap-6 sm:mt-8 lg:grid-cols-[190px_1fr] lg:items-center">
                    <div class="relative mx-auto h-[170px] w-[170px] sm:h-[190px] sm:w-[190px]">
                        <div class="absolute inset-0 rounded-full" style="{{ $donutGradient }}"></div>
                        <div class="absolute inset-[24px] flex flex-col items-center justify-center rounded-full bg-[#10182d] sm:inset-[26px]">
                            <div class="text-[30px] font-semibold text-white sm:text-[34px]">{{ $totalProjects }}</div>
                            <div class="mt-1 text-[14px] text-white/50 sm:text-[15px]">Total</div>
                        </div>
                    </div>
                    <div class="space-y-5">
                        @foreach ($overviewSegments as $segment)
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3 text-[15px] text-white/88">
                                    <span class="h-3 w-3 rounded-full {{ $segment['dotClass'] }}"></span>
                                    {{ $segment['label'] }}
                                </div>
                                <span class="text-[15px] font-semibold text-white">{{ $segment['count'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(18,24,43,0.98)_100%)] p-4 shadow-[0_28px_60px_rgba(2,8,22,0.3)] sm:p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-[16px] font-semibold text-white">Latest Projects</h2>
                    <a href="{{ route('admin.projects.index') }}" class="text-[15px] text-[#6871ff] hover:underline">View All</a>
                </div>
                @if ($latestProjects->isEmpty())
                    <div class="py-12 text-center text-[15px] text-white/50">
                        No projects added yet.
                    </div>
                @else
                    <div class="mt-6 space-y-4">
                        @foreach ($latestProjects as $project)
                            <a href="{{ route('admin.projects.edit', $project) }}" class="grid gap-4 rounded-[18px] py-1 transition hover:bg-white/[0.02] sm:grid-cols-[108px_minmax(0,1fr)_110px_120px] sm:items-center">
                                <div class="h-[76px] overflow-hidden rounded-[14px] bg-[linear-gradient(135deg,#1b2550_0%,#312d6f_100%)] shadow-[0_12px_24px_rgba(6,11,26,0.18)]">
                                    @if ($project->featured_image_path)
                                        <img src="{{ asset('storage/' . $project->featured_image_path) }}" alt="{{ $project->project_title }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="grid h-full grid-cols-3 gap-1.5 p-2.5">
                                            @for ($i = 0; $i < 9; $i++)
                                                <span class="rounded-[4px] bg-white/12"></span>
                                            @endfor
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h3 class="truncate text-[17px] font-semibold text-white">{{ $project->project_title }}</h3>
                                    <p class="mt-1 truncate text-[15px] text-white/55">{{ $project->client }}</p>
                                </div>
                                <div>
                                    <span class="{{ $project->is_active ? 'bg-[#1c5b34] text-[#7ee38e]' : 'bg-[#3b2a2a] text-[#ff9a9a]' }} inline-flex rounded-full px-4 py-1.5 text-[13px] font-medium">
                                        {{ $project->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                                <div class="text-[15px] text-white/45 sm:text-right">{{ $project->created_at?->format('M j, Y') }}</div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        </section>
    </div>
</x-layouts.admin>
