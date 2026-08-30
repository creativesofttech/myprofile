<x-layouts.admin title="Dashboard" subtitle="Welcome back, Mohammed Rukhumuddin" current="dashboard" mobileCurrent="about" :user="$user">
    <div class="space-y-5">
        <section class="grid grid-cols-2 gap-4 sm:gap-5 xl:grid-cols-4">
                @foreach ([
                    ['label' => 'Total Projects', 'value' => '24', 'note' => 'this month', 'accent' => '&uarr; 20%', 'tone' => 'bg-[linear-gradient(135deg,#5130d7_0%,#5b63ff_100%)]', 'icon' => 'user'],
                    ['label' => 'Experience', 'value' => '5+', 'note' => 'Years of Experience', 'accent' => null, 'tone' => 'bg-[linear-gradient(135deg,#244994_0%,#3f6dff_100%)]', 'icon' => 'briefcase'],
                    ['label' => 'Messages', 'value' => '18', 'note' => 'this month', 'accent' => '&uarr; 12%', 'tone' => 'bg-[linear-gradient(135deg,#214f3f_0%,#2d7b4a_100%)]', 'icon' => 'mail'],
                    ['label' => 'Achievements', 'value' => '12', 'note' => 'Total Achievements', 'accent' => null, 'tone' => 'bg-[linear-gradient(135deg,#715021_0%,#8d6424_100%)]', 'icon' => 'trophy'],
                ] as $card)
                    <article class="flex h-full flex-col rounded-[24px] border border-white/6 bg-[linear-gradient(180deg,rgba(22,30,52,0.95)_0%,rgba(18,24,43,0.95)_100%)] p-4 shadow-[0_20px_45px_rgba(3,8,20,0.3)] sm:p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-4">
                                <div class="{{ $card['tone'] }} flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-[18px] text-white shadow-[0_14px_30px_rgba(92,91,255,0.12)] sm:h-[70px] sm:w-[70px]">
                                    @if ($card['icon'] === 'user')
                                        <svg viewBox="0 0 24 24" class="h-6 w-6 sm:h-8 sm:w-8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M20 21a8 8 0 1 0-16 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                            <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="1.8"/>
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
                                        <svg viewBox="0 0 24 24" class="h-6 w-6 text-[#ffbe2c] sm:h-8 sm:w-8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M8 5h8v3a4 4 0 0 1-8 0V5Z" fill="currentColor"/>
                                            <path d="M8 6H5.5A1.5 1.5 0 0 0 4 7.5V8a4 4 0 0 0 4 4M16 6h2.5A1.5 1.5 0 0 1 20 7.5V8a4 4 0 0 1-4 4M12 12v4M9 21h6M8 17h8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-[14px] text-white/78 sm:text-[16px]">{{ $card['label'] }}</p>
                                    <div class="mt-2 text-[32px] font-semibold leading-none text-white sm:text-[42px]">{{ $card['value'] }}</div>
                                </div>
                            </div>
                            <button type="button" class="shrink-0 text-white/45">&bull;&bull;&bull;</button>
                        </div>
                        <div class="mt-auto pt-4 sm:pt-5">
                            @if ($card['accent'])
                                <p class="text-[13px] text-[#4cd474] sm:text-[15px]">
                                    <span class="font-medium">{!! $card['accent'] !!}</span>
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
                    <button type="button" class="inline-flex h-[40px] items-center gap-3 rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[14px] text-white/90 sm:h-[42px] sm:px-4 sm:text-[15px]">
                        <span>This Month</span>
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>

                <div class="px-4 py-4 sm:px-6 sm:py-6">
                    <div class="relative h-[240px] rounded-[22px] bg-[linear-gradient(180deg,rgba(255,255,255,0.01)_0%,rgba(255,255,255,0.02)_100%)] p-3 sm:h-[290px] sm:p-5">
                        <canvas id="profile-views-chart" class="relative z-10 h-full w-full"></canvas>
                    </div>

                    <div class="mt-4 grid gap-3 rounded-[20px] bg-white/[0.03] p-4 sm:mt-5 sm:gap-4 sm:p-5 md:grid-cols-3">
                        <div class="flex items-center gap-4">
                            <div class="flex h-[46px] w-[46px] items-center justify-center rounded-[14px] bg-[#2e2956] text-[#6d63ff]">
                                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/></svg>
                            </div>
                            <div>
                                <div class="text-[16px] font-semibold text-white">2,450</div>
                                <div class="text-[14px] text-white/55">Total Views</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 md:border-x md:border-white/6 md:px-6">
                            <div class="flex h-[46px] w-[46px] items-center justify-center rounded-[14px] bg-[#202d59] text-[#4574ff]">
                                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="10" cy="7" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 4.13a3 3 0 0 1 0 5.74" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            </div>
                            <div>
                                <div class="text-[16px] font-semibold text-white">1,245</div>
                                <div class="text-[14px] text-white/55">Unique Visitors</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 md:pl-2">
                            <div class="flex h-[46px] w-[46px] items-center justify-center rounded-[14px] bg-[#1f2648] text-[#3b6cff]">
                                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.8"/><path d="M12 8v4l2.5 2.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                            <div>
                                <div class="text-[16px] font-semibold text-white">3m 45s</div>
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
                    <a href="#" class="text-[15px] text-[#6871ff]">View All</a>
                </div>

                <div class="divide-y divide-white/6">
                    @foreach ([
                        ['name' => 'Arjun Patel', 'message' => 'Interested in collaborating on a project.', 'time' => '2h ago', 'color' => 'from-[#6a54f8] to-[#5863ff]', 'initial' => 'A'],
                        ['name' => 'Sarah Johnson', 'message' => 'Great portfolio! I have a job opportunity.', 'time' => '5h ago', 'color' => 'from-[#2866ff] to-[#4e89ff]', 'initial' => 'S'],
                        ['name' => 'Rahul Mehta', 'message' => 'Can we discuss a potential project?', 'time' => '1d ago', 'color' => 'from-[#44c85e] to-[#2d9b49]', 'initial' => 'R'],
                        ['name' => 'Priya Sharma', 'message' => 'Loved your work on the UI/UX case study.', 'time' => '2d ago', 'color' => 'from-[#f49b20] to-[#d97b0a]', 'initial' => 'P'],
                    ] as $message)
                        <article class="grid gap-3 px-4 py-4 sm:grid-cols-[56px_minmax(0,1fr)_72px_14px] sm:items-center sm:gap-4 sm:px-6 sm:py-5">
                            <div class="flex h-[42px] w-[42px] items-center justify-center rounded-full bg-gradient-to-br {{ $message['color'] }} text-[19px] font-medium text-white shadow-[0_14px_28px_rgba(5,10,25,0.18)]">{{ $message['initial'] }}</div>
                            <div class="min-w-0">
                                <h3 class="truncate text-[15px] font-semibold text-white">{{ $message['name'] }}</h3>
                                <p class="text-[15px] leading-[1.45] text-white/62 sm:truncate">{{ $message['message'] }}</p>
                            </div>
                            <div class="text-[14px] text-white/48 sm:text-right sm:text-[15px]">{{ $message['time'] }}</div>
                            <div class="hidden justify-end sm:flex"><span class="h-2.5 w-2.5 rounded-full bg-[#6a63ff]"></span></div>
                        </article>
                    @endforeach
                </div>
            </section>
        </section>

        <section class="grid gap-5 xl:grid-cols-[0.95fr_1.35fr]">
            <section class="rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(18,24,43,0.98)_100%)] p-4 shadow-[0_28px_60px_rgba(2,8,22,0.3)] sm:p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-[16px] font-semibold text-white">Projects Overview</h2>
                    <a href="#" class="text-[15px] text-[#6871ff]">View All</a>
                </div>
                <div class="mt-6 grid gap-6 sm:mt-8 lg:grid-cols-[190px_1fr] lg:items-center">
                    <div class="relative mx-auto h-[170px] w-[170px] sm:h-[190px] sm:w-[190px]">
                        <div class="absolute inset-0 rounded-full bg-[conic-gradient(#5a4df9_0_180deg,#315de8_180deg_270deg,#40bf57_270deg_320deg,#ffbf2a_320deg_350deg,#ef9126_350deg_360deg)]"></div>
                        <div class="absolute inset-[24px] flex flex-col items-center justify-center rounded-full bg-[#10182d] sm:inset-[26px]">
                            <div class="text-[30px] font-semibold text-white sm:text-[34px]">24</div>
                            <div class="mt-1 text-[14px] text-white/50 sm:text-[15px]">Total</div>
                        </div>
                    </div>
                    <div class="space-y-5">
                        <div class="flex items-center justify-between gap-4"><div class="flex items-center gap-3 text-[15px] text-white/88"><span class="h-3 w-3 rounded-full bg-[#5d4cf9]"></span>Web Development</div><span class="text-[15px] font-semibold text-white">12</span></div>
                        <div class="flex items-center justify-between gap-4"><div class="flex items-center gap-3 text-[15px] text-white/88"><span class="h-3 w-3 rounded-full bg-[#3764f0]"></span>Full Stack</div><span class="text-[15px] font-semibold text-white">6</span></div>
                        <div class="flex items-center justify-between gap-4"><div class="flex items-center gap-3 text-[15px] text-white/88"><span class="h-3 w-3 rounded-full bg-[#ffbe29]"></span>UI/UX Design</div><span class="text-[15px] font-semibold text-white">4</span></div>
                        <div class="flex items-center justify-between gap-4"><div class="flex items-center gap-3 text-[15px] text-white/88"><span class="h-3 w-3 rounded-full bg-[#ef962e]"></span>Other</div><span class="text-[15px] font-semibold text-white">2</span></div>
                    </div>
                </div>
            </section>

            <section class="rounded-[26px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(18,24,43,0.98)_100%)] p-4 shadow-[0_28px_60px_rgba(2,8,22,0.3)] sm:p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-[16px] font-semibold text-white">Latest Projects</h2>
                    <a href="#" class="text-[15px] text-[#6871ff]">View All</a>
                </div>
                <div class="mt-6 space-y-4">
                    @foreach ([
                        ['title' => 'Portfolio Website', 'type' => 'Personal Portfolio', 'status' => 'Live', 'statusClass' => 'bg-[#1c5b34] text-[#7ee38e]', 'date' => 'May 25, 2024'],
                        ['title' => 'E-Commerce Dashboard', 'type' => 'Dashboard Template', 'status' => 'Live', 'statusClass' => 'bg-[#1c5b34] text-[#7ee38e]', 'date' => 'May 18, 2024'],
                        ['title' => 'Task Manager App', 'type' => 'Mobile Application', 'status' => 'In Progress', 'statusClass' => 'bg-[#163c8b] text-[#6ea0ff]', 'date' => 'May 10, 2024'],
                    ] as $project)
                        <article class="grid gap-4 rounded-[18px] py-1 sm:grid-cols-[108px_minmax(0,1fr)_110px_120px] sm:items-center">
                            <div class="h-[76px] rounded-[14px] bg-[linear-gradient(135deg,#1b2550_0%,#312d6f_100%)] p-2.5 shadow-[0_12px_24px_rgba(6,11,26,0.18)]">
                                <div class="grid h-full grid-cols-3 gap-1.5 rounded-[10px] border border-white/8 bg-white/4 p-2">
                                    @for ($i = 0; $i < 9; $i++)
                                        <span class="rounded-[4px] bg-white/12"></span>
                                    @endfor
                                </div>
                            </div>
                            <div class="min-w-0">
                                <h3 class="truncate text-[17px] font-semibold text-white">{{ $project['title'] }}</h3>
                                <p class="mt-1 text-[15px] text-white/55">{{ $project['type'] }}</p>
                            </div>
                            <div><span class="{{ $project['statusClass'] }} inline-flex rounded-full px-4 py-1.5 text-[13px] font-medium">{{ $project['status'] }}</span></div>
                            <div class="text-[15px] text-white/45 sm:text-right">{{ $project['date'] }}</div>
                        </article>
                    @endforeach
                </div>
            </section>
        </section>
    </div>
</x-layouts.admin>
