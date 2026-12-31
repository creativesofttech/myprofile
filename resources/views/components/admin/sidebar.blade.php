@props([
    'current' => 'dashboard',
])

@php
    $items = [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'href' => route('dashboard')],
        ['key' => 'profile', 'label' => 'Profile', 'icon' => 'user', 'href' => route('admin.profile.edit')],
        ['key' => 'projects', 'label' => 'Projects', 'icon' => 'folder', 'href' => route('admin.projects.index')],
        ['key' => 'experience', 'label' => 'Experience', 'icon' => 'briefcase', 'href' => route('admin.experiences.index')],
        ['key' => 'education', 'label' => 'Education', 'icon' => 'bag', 'href' => route('admin.education.index')],
        ['key' => 'skills', 'label' => 'Skills', 'icon' => 'spark', 'href' => route('admin.skills.index')],
        ['key' => 'certifications', 'label' => 'Certifications', 'icon' => 'cert', 'href' => '#'],
        ['key' => 'testimonials', 'label' => 'Testimonials', 'icon' => 'chat', 'href' => '#'],
        ['key' => 'messages', 'label' => 'Contact Messages', 'icon' => 'mail', 'href' => route('admin.messages.index')],
        [
            'key' => 'blog',
            'label' => 'Blogs',
            'icon' => 'doc',
            'children' => [
                ['key' => 'blog-posts', 'label' => 'Posts', 'href' => route('admin.blog-posts.index')],
                ['key' => 'blog-categories', 'label' => 'Categories', 'href' => route('admin.blog-categories.index')],
                ['key' => 'blog-tags', 'label' => 'Tags', 'href' => route('admin.blog-tags.index')],
            ],
        ],
        [
            'key' => 'ai-studio',
            'label' => 'AI Studio',
            'icon' => 'spark',
            'children' => [
                ['key' => 'ai-social-posts', 'label' => 'Social Creatives', 'href' => route('admin.ai-social-posts.index')],
                ['key' => 'ai-code-snippets', 'label' => 'Dev Snippets', 'href' => route('admin.ai-code-snippets.index')],
            ],
        ],
        ['key' => 'settings', 'label' => 'SEO Settings', 'icon' => 'settings', 'href' => route('admin.seo.edit')],
    ];

    $iconMap = [
        'dashboard' => '<path d="M4 5.5A1.5 1.5 0 0 1 5.5 4H10v6H4V5.5Zm0 8H10v6H5.5A1.5 1.5 0 0 1 4 18v-4.5ZM13 4h4.5A1.5 1.5 0 0 1 19 5.5V10h-6V4Zm0 9h6V18a1.5 1.5 0 0 1-1.5 1.5H13v-6Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
        'user' => '<path d="M20 21a8 8 0 1 0-16 0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="7" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/>',
        'folder' => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
        'briefcase' => '<rect x="3.5" y="6.5" width="17" height="13" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M9 6.5v-1A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5v1" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M3.5 11.5h17" fill="none" stroke="currentColor" stroke-width="1.8"/>',
        'bag' => '<path d="M5 8h14l-1 11H6L5 8Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 8V6.8A2.8 2.8 0 0 1 11.8 4h.4A2.8 2.8 0 0 1 15 6.8V8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
        'spark' => '<path d="m4 12 4-1.5L9.5 6 11 10l5-2-2 5 4 1.5-4 1.5 2 5-5-2-1.5 4L8 18.5 4 20l2-5L2 13.5 6 12Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>',
        'cert' => '<path d="M7 10.5 12 6l5 4.5v6L12 21l-5-4.5v-6Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9.5 12.5 12 15l2.5-2.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'chat' => '<path d="M5 6.5A2.5 2.5 0 0 1 7.5 4h4A2.5 2.5 0 0 1 14 6.5v4A2.5 2.5 0 0 1 11.5 13H9l-3 2v-2.5A2.5 2.5 0 0 1 5 10.5v-4Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 10h2.5A2.5 2.5 0 0 1 19 12.5v3A2.5 2.5 0 0 1 16.5 18H15l-2 2v-2a2.5 2.5 0 0 1-2.5-2.5V15" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
        'mail' => '<rect x="3.5" y="5.5" width="17" height="13" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m5 7 7 5 7-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'doc' => '<path d="M7 3.5h7l4 4V20a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 20V5A1.5 1.5 0 0 1 7.5 3.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 3.5V8h4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 12h6M9 16h6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
        'settings' => '<circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M19 12a7 7 0 0 0-.09-1l2-1.55-2-3.46-2.43.76a7.11 7.11 0 0 0-1.73-1L14.5 3h-5l-.25 2.75a7.11 7.11 0 0 0-1.73 1l-2.43-.76-2 3.46 2 1.55a7 7 0 0 0 0 2l-2 1.55 2 3.46 2.43-.76a7.11 7.11 0 0 0 1.73 1L9.5 21h5l.25-2.75a7.11 7.11 0 0 0 1.73-1l2.43.76 2-3.46-2-1.55c.06-.33.09-.66.09-1Z" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/>',
    ];
@endphp

<aside id="admin-sidebar" class="group/sidebar fixed inset-y-0 left-0 z-40 flex w-[275px] flex-col border-r border-white/6 bg-[linear-gradient(180deg,#0c1428_0%,#0b1224_100%)] transition-all duration-300 lg:translate-x-0" data-collapsed="false">
    <div class="flex h-[80px] items-center border-b border-white/6 px-7 group-data-[collapsed=true]/sidebar:justify-center group-data-[collapsed=true]/sidebar:px-5">
        <a href="{{ route('dashboard') }}" class="flex items-center overflow-hidden">
            <img src="/assests/images/mr-logo-light.png" alt="MR logo light" class="admin-logo-dark h-10 w-auto shrink-0 object-contain">
            <img src="/assests/images/mr-logo-dark.png" alt="MR logo dark" class="admin-logo-light hidden h-10 w-auto shrink-0 object-contain">
        </a>
    </div>

    <nav class="flex-1 space-y-2 overflow-y-auto px-3 py-8">
        @foreach ($items as $item)
            @if (!empty($item['children']))
                @php($childKeys = array_column($item['children'], 'key'))
                @php($groupActive = in_array($current, $childKeys, true))
                <div data-sidebar-group data-open="{{ $groupActive ? 'true' : 'false' }}">
                    <button
                        type="button"
                        data-sidebar-group-toggle
                        aria-expanded="{{ $groupActive ? 'true' : 'false' }}"
                        class="{{ $groupActive ? 'bg-white/8 text-white' : 'text-white/80 hover:bg-white/5 hover:text-white' }} flex h-[50px] w-full items-center gap-4 rounded-[14px] px-5 text-left transition-all duration-200 group-data-[collapsed=true]/sidebar:mx-auto group-data-[collapsed=true]/sidebar:w-[50px] group-data-[collapsed=true]/sidebar:justify-center group-data-[collapsed=true]/sidebar:gap-0 group-data-[collapsed=true]/sidebar:px-0"
                    >
                        <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">{!! $iconMap[$item['icon']] !!}</svg>
                        <span class="flex-1 whitespace-nowrap text-[15px] font-medium transition-opacity duration-200 group-data-[collapsed=true]/sidebar:pointer-events-none group-data-[collapsed=true]/sidebar:w-0 group-data-[collapsed=true]/sidebar:overflow-hidden group-data-[collapsed=true]/sidebar:opacity-0">{{ $item['label'] }}</span>
                        <svg viewBox="0 0 20 20" data-sidebar-chevron class="{{ $groupActive ? 'rotate-180' : '' }} h-4 w-4 shrink-0 text-white/60 transition-transform duration-200 group-data-[collapsed=true]/sidebar:hidden" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>

                    <div data-sidebar-group-panel class="{{ $groupActive ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]' }} grid transition-[grid-template-rows] duration-200 group-data-[collapsed=true]/sidebar:hidden">
                        <ul class="space-y-1 overflow-hidden pl-4 pt-1.5">
                            @foreach ($item['children'] as $child)
                                @php($isChildActive = $current === $child['key'])
                                <li>
                                    <a
                                        href="{{ $child['href'] }}"
                                        class="{{ $isChildActive ? 'bg-[linear-gradient(90deg,#5b46f9_0%,#5a63ff_100%)] text-white shadow-[0_12px_24px_rgba(85,79,255,0.22)]' : 'text-white/70 hover:bg-white/5 hover:text-white' }} flex h-[42px] items-center gap-3 rounded-[12px] px-4 text-[14px] font-medium transition"
                                    >
                                        <span class="{{ $isChildActive ? 'bg-white' : 'bg-white/40' }} h-1.5 w-1.5 shrink-0 rounded-full"></span>
                                        <span class="truncate">{{ $child['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @else
                @php($isActive = $current === $item['key'])
                <a
                    href="{{ $item['href'] }}"
                    class="{{ $isActive ? 'bg-[linear-gradient(90deg,#5b46f9_0%,#5a63ff_100%)] text-white shadow-[0_18px_30px_rgba(85,79,255,0.22)]' : 'text-white/80 hover:bg-white/5 hover:text-white' }} flex h-[50px] items-center gap-4 rounded-[14px] px-5 transition-all duration-200 group-data-[collapsed=true]/sidebar:mx-auto group-data-[collapsed=true]/sidebar:w-[50px] group-data-[collapsed=true]/sidebar:justify-center group-data-[collapsed=true]/sidebar:gap-0 group-data-[collapsed=true]/sidebar:px-0"
                >
                    <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">{!! $iconMap[$item['icon']] !!}</svg>
                    <span class="whitespace-nowrap text-[15px] font-medium transition-opacity duration-200 group-data-[collapsed=true]/sidebar:pointer-events-none group-data-[collapsed=true]/sidebar:w-0 group-data-[collapsed=true]/sidebar:overflow-hidden group-data-[collapsed=true]/sidebar:opacity-0">{{ $item['label'] }}</span>
                </a>
            @endif
        @endforeach
    </nav>

    <div class="border-t border-white/6 p-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex h-[52px] w-full items-center gap-4 rounded-[14px] border border-white/8 bg-white/[0.03] px-5 text-left text-white/92 transition hover:bg-white/6 group-data-[collapsed=true]/sidebar:mx-auto group-data-[collapsed=true]/sidebar:w-[52px] group-data-[collapsed=true]/sidebar:justify-center group-data-[collapsed=true]/sidebar:gap-0 group-data-[collapsed=true]/sidebar:px-0">
                <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M9 21H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="m16 17 5-5-5-5M21 12H9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="whitespace-nowrap text-[15px] font-medium transition-opacity duration-200 group-data-[collapsed=true]/sidebar:pointer-events-none group-data-[collapsed=true]/sidebar:w-0 group-data-[collapsed=true]/sidebar:overflow-hidden group-data-[collapsed=true]/sidebar:opacity-0">Sign Out</span>
            </button>
        </form>
    </div>
</aside>
