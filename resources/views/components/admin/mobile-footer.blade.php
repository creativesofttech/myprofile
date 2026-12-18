@props([
    'current' => 'about',
])

@php
    $items = [
        ['key' => 'about', 'label' => 'About', 'icon' => 'home', 'href' => route('dashboard')],
        ['key' => 'experience', 'label' => 'Experience', 'icon' => 'briefcase', 'href' => route('admin.experiences.index')],
        ['key' => 'education', 'label' => 'Education', 'icon' => 'school', 'href' => route('admin.education.index')],
        ['key' => 'projects', 'label' => 'Projects', 'icon' => 'puzzle', 'href' => route('admin.projects.index')],
        ['key' => 'contact', 'label' => 'Messages', 'icon' => 'mail', 'href' => route('admin.messages.index')],
    ];

    $iconMap = [
        'home' => '<path d="M4 10.5 12 4l8 6.5V20a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 20v-9.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 21v-5.5h6V21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
        'briefcase' => '<rect x="3.5" y="6.5" width="17" height="13" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M9 6.5v-1A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5v1" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M3.5 11.5h17" fill="none" stroke="currentColor" stroke-width="1.8"/>',
        'school' => '<path d="M3 9l9-5 9 5-9 5-9-5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M7 11v4c0 1.7 2.2 3 5 3s5-1.3 5-3v-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
        'puzzle' => '<path d="M9 4.5A2.5 2.5 0 0 1 14 4.5V6h2.5A1.5 1.5 0 0 1 18 7.5V10h1.5a2.5 2.5 0 1 1 0 5H18v2.5a1.5 1.5 0 0 1-1.5 1.5H14v-1.5a2.5 2.5 0 1 0-5 0V19H6.5A1.5 1.5 0 0 1 5 17.5V15H3.5a2.5 2.5 0 1 1 0-5H5V7.5A1.5 1.5 0 0 1 6.5 6H9V4.5Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>',
        'mail' => '<rect x="3.5" y="5.5" width="17" height="13" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m5 7 7 5 7-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
    ];
@endphp

<nav class="fixed inset-x-3 bottom-3 z-30 rounded-[28px] border border-white/8 bg-[linear-gradient(180deg,rgba(18,25,43,0.98)_0%,rgba(14,20,37,0.98)_100%)] px-3 py-3 shadow-[0_24px_60px_rgba(0,0,0,0.35)] backdrop-blur xl:hidden">
    <div class="grid grid-cols-5 gap-1">
        @foreach ($items as $item)
            @php($isActive = $current === $item['key'])
            <a href="{{ $item['href'] }}" class="flex min-w-0 flex-col items-center gap-2 rounded-[18px] px-1 py-2 text-center">
                <svg viewBox="0 0 24 24" class="{{ $isActive ? 'text-[#6b63ff]' : 'text-white/58' }} h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">{!! $iconMap[$item['icon']] !!}</svg>
                <span class="{{ $isActive ? 'text-[#6b63ff]' : 'text-white/72' }} truncate text-[11px] font-medium sm:text-[13px]">{{ $item['label'] }}</span>
                <span class="{{ $isActive ? 'bg-[#6b63ff]' : 'bg-transparent' }} h-[2px] w-10 rounded-full transition-colors"></span>
            </a>
        @endforeach
    </div>
</nav>
