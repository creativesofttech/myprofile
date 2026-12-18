@props([
    'user',
    'title' => 'Dashboard',
    'subtitle' => 'Welcome back',
])

<header id="admin-header" class="flex min-h-[80px] items-center justify-between gap-4 border-b border-white/6 px-5 py-2.5 sm:px-7 lg:h-[80px] xl:px-8">
    <div class="min-w-0 flex-1">
        <div class="flex items-center gap-2.5 sm:gap-3">
            <button
                type="button"
                id="admin-sidebar-toggle"
                class="-ml-1 inline-flex h-8 w-8 shrink-0 items-center justify-start text-white/82 outline-none transition hover:text-white focus:outline-none focus-visible:outline-none focus:ring-0"
                aria-label="Toggle sidebar"
            >
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </button>

            <h1 class="min-w-0 truncate text-[18px] font-semibold leading-tight text-white sm:text-[20px]">{{ $title }}</h1>
        </div>

        @if (filled($subtitle))
            <p class="mt-0.5 truncate text-[13px] leading-tight text-white/68 sm:text-[14px]">{{ $subtitle }}</p>
        @endif
    </div>

    <div class="flex shrink-0 items-center gap-3 sm:gap-4">
        <label class="hidden h-[42px] w-[360px] items-center gap-3 rounded-full border border-white/6 bg-white/[0.03] px-4 text-white/44 xl:flex">
            <svg viewBox="0 0 24 24" class="h-4.5 w-4.5 shrink-0" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/>
                <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            <input type="text" placeholder="Search anything..." class="w-full border-0 bg-transparent p-0 text-[14px] text-white outline-none placeholder:text-white/38">
        </label>

        <button
            type="button"
            id="admin-theme-toggle"
            aria-label="Toggle light and dark mode"
            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/85 outline-none transition hover:bg-white/[0.08] hover:text-white focus:outline-none focus-visible:outline-none focus:ring-0"
        >
            <svg id="admin-theme-sun" viewBox="0 0 24 24" class="h-4.5 w-4.5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/>
                <path d="M12 2.5v2M12 19.5v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2.5 12h2M19.5 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            <svg id="admin-theme-moon" viewBox="0 0 24 24" class="hidden h-4.5 w-4.5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5a8.5 8.5 0 1 0 11 11Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
            </svg>
        </button>

        @php
            $avatarPath = $user->profile?->avatar_path;
            $avatarUrl = $avatarPath ? asset('storage/' . $avatarPath) : null;
            $avatarInitial = strtoupper(mb_substr(trim((string) ($user->profile?->first_name ?: $user->name)), 0, 1)) ?: 'R';
        @endphp

        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2.5 text-left outline-none focus:outline-none">
            <div class="flex h-[42px] w-[42px] items-center justify-center rounded-full border border-white/8 bg-[radial-gradient(circle_at_30%_30%,#4156c8_0%,#33418a_55%,#27335e_100%)]">
                @if ($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="h-[34px] w-[34px] rounded-full object-cover">
                @else
                    <div class="flex h-[34px] w-[34px] items-center justify-center rounded-full bg-[#121b34] text-[14px] font-semibold text-white">{{ $avatarInitial }}</div>
                @endif
            </div>
            <div class="hidden sm:block">
                <p class="max-w-[150px] truncate text-[14px] font-medium text-white">{{ $user->name }}</p>
            </div>
        </a>
    </div>
</header>
