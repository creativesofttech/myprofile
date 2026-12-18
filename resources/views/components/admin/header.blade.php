@props([
    'user',
    'title' => 'Dashboard',
    'subtitle' => 'Welcome back',
])

<header class="border-b border-white/6 px-5 py-6 sm:px-7 sm:py-6 xl:px-8">
    <div class="flex items-center justify-between gap-4">
        <button
            type="button"
            id="admin-sidebar-toggle"
            class="inline-flex h-14 w-14 items-center justify-center rounded-full text-white/82 outline-none transition hover:text-white focus:outline-none focus-visible:outline-none focus:ring-0"
            aria-label="Toggle sidebar"
        >
            <svg viewBox="0 0 24 24" class="h-7 w-7" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </button>
        <div class="mr-auto min-w-0">
            <h1 class="text-[18px] font-semibold text-white sm:text-[20px]">{{ $title }}</h1>
            <p class="mt-1 max-w-[230px] text-[15px] leading-[1.45] text-white/72 sm:max-w-none sm:text-[16px]">{{ $subtitle }}</p>
        </div>
        <label class="hidden xl:flex h-[52px] w-[420px] items-center gap-3 rounded-full border border-white/6 bg-white/[0.03] px-5 text-white/44">
            <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/>
                <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            <input type="text" placeholder="Search anything..." class="w-full border-0 bg-transparent p-0 text-[15px] text-white outline-none placeholder:text-white/38">
        </label>

        @php
            $unreadMessagesCount = \App\Models\ContactMessage::query()->where('is_read', false)->count();
        @endphp

        <div class="flex items-center gap-3 sm:gap-4">
            <a href="{{ route('admin.messages.index') }}" aria-label="Contact Messages" class="relative inline-flex h-11 w-11 items-center justify-center text-white/80 transition hover:text-white">
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M15 17H5l1.3-1.6A2 2 0 0 0 6.8 14V10a5.2 5.2 0 0 1 10.4 0v4c0 .47.16.92.5 1.28L19 17h-4Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M10 19a2 2 0 0 0 4 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                @if ($unreadMessagesCount > 0)
                    <span class="absolute right-[1px] top-0 inline-flex h-6 min-w-6 items-center justify-center rounded-full bg-[#5f63ff] px-1 text-[12px] font-medium text-white">{{ $unreadMessagesCount }}</span>
                @endif
            </a>

            @php
                $avatarPath = $user->profile?->avatar_path;
                $avatarUrl = $avatarPath ? asset('storage/' . $avatarPath) : null;
                $avatarInitial = strtoupper(mb_substr(trim((string) ($user->profile?->first_name ?: $user->name)), 0, 1)) ?: 'R';
            @endphp

            <button type="button" class="flex items-center gap-3 text-left">
                <div class="flex h-[52px] w-[52px] items-center justify-center rounded-full border border-white/8 bg-[radial-gradient(circle_at_30%_30%,#4156c8_0%,#33418a_55%,#27335e_100%)]">
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="h-[42px] w-[42px] rounded-full object-cover">
                    @else
                        <div class="flex h-[42px] w-[42px] items-center justify-center rounded-full bg-[#121b34] text-[16px] font-semibold text-white">{{ $avatarInitial }}</div>
                    @endif
                </div>
                <div class="hidden sm:block">
                    <p class="max-w-[150px] truncate text-[15px] font-medium text-white">{{ $user->name }}</p>
                </div>
                <svg viewBox="0 0 24 24" class="hidden h-4 w-4 text-white/74 sm:block" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </div>
</header>
