@props([
    'title' => 'Dashboard',
    'subtitle' => '',
    'current' => 'dashboard',
    'mobileCurrent' => 'about',
    'user',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="business" data-admin-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title }} | Admin</title>

        <script>
            (() => {
                try {
                    const savedTheme = localStorage.getItem('admin-theme');
                    document.documentElement.dataset.adminTheme = savedTheme === 'light' ? 'light' : 'dark';
                } catch {}
            })();
        </script>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[#070d1b] font-sans text-white">
        <div id="admin-shell" class="min-h-screen bg-[radial-gradient(circle_at_top,#131c33_0%,#0b1221_45%,#070d1b_100%)] transition-colors duration-200">
            <x-admin.sidebar :current="$current" />

            <div id="admin-main" class="min-h-screen pl-0 transition-all duration-300 lg:pl-[275px]">
                <div class="min-h-screen">
                    <x-admin.header :user="$user" :title="$title" :subtitle="$subtitle" />
                    <main class="px-5 py-5 pb-32 sm:px-8 sm:py-6 sm:pb-36 xl:pb-6">
                        {{ $slot }}
                    </main>
                </div>
            </div>

            <x-admin.mobile-footer :current="$mobileCurrent" />
        </div>

        <script>
            (() => {
                const sidebar = document.getElementById('admin-sidebar');
                const main = document.getElementById('admin-main');
                const toggle = document.getElementById('admin-sidebar-toggle');

                if (sidebar && main && toggle) {
                    const mediaQuery = window.matchMedia('(min-width: 1024px)');

                    const applyState = () => {
                        const collapsed = sidebar.dataset.collapsed === 'true';
                        const mobileOpen = sidebar.dataset.mobileOpen === 'true';

                        if (mediaQuery.matches) {
                            sidebar.classList.remove('-translate-x-full');
                            sidebar.classList.add('translate-x-0');
                            sidebar.style.width = collapsed ? '96px' : '275px';
                            main.style.paddingLeft = collapsed ? '96px' : '275px';
                        } else {
                            sidebar.style.width = '275px';
                            main.style.paddingLeft = '0px';
                            sidebar.classList.toggle('-translate-x-full', !mobileOpen);
                            sidebar.classList.toggle('translate-x-0', mobileOpen);
                        }
                    };

                    sidebar.dataset.mobileOpen = 'false';
                    applyState();

                    toggle.addEventListener('click', () => {
                        if (mediaQuery.matches) {
                            sidebar.dataset.collapsed = sidebar.dataset.collapsed === 'true' ? 'false' : 'true';
                        } else {
                            sidebar.dataset.mobileOpen = sidebar.dataset.mobileOpen === 'true' ? 'false' : 'true';
                        }
                        applyState();
                    });

                    mediaQuery.addEventListener('change', () => {
                        sidebar.dataset.mobileOpen = 'false';
                        applyState();
                    });

                    sidebar.querySelectorAll('[data-sidebar-group-toggle]').forEach((groupToggle) => {
                        groupToggle.addEventListener('click', () => {
                            const group = groupToggle.closest('[data-sidebar-group]');
                            const panel = group?.querySelector('[data-sidebar-group-panel]');
                            const chevron = groupToggle.querySelector('[data-sidebar-chevron]');
                            if (!group || !panel) return;

                            if (mediaQuery.matches && sidebar.dataset.collapsed === 'true') {
                                sidebar.dataset.collapsed = 'false';
                                applyState();
                                group.dataset.open = 'true';
                            } else {
                                group.dataset.open = group.dataset.open === 'true' ? 'false' : 'true';
                            }

                            const isOpen = group.dataset.open === 'true';
                            groupToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                            panel.classList.toggle('grid-rows-[1fr]', isOpen);
                            panel.classList.toggle('grid-rows-[0fr]', !isOpen);
                            chevron?.classList.toggle('rotate-180', isOpen);
                        });
                    });
                }

                const themeToggle = document.getElementById('admin-theme-toggle');
                const sunIcon = document.getElementById('admin-theme-sun');
                const moonIcon = document.getElementById('admin-theme-moon');

                const syncThemeUi = () => {
                    const isLight = document.documentElement.dataset.adminTheme === 'light';
                    sunIcon?.classList.toggle('hidden', isLight);
                    moonIcon?.classList.toggle('hidden', !isLight);
                };

                syncThemeUi();

                themeToggle?.addEventListener('click', () => {
                    const nextTheme = document.documentElement.dataset.adminTheme === 'light' ? 'dark' : 'light';
                    document.documentElement.dataset.adminTheme = nextTheme;
                    try {
                        localStorage.setItem('admin-theme', nextTheme);
                    } catch {}
                    syncThemeUi();
                });
            })();
        </script>
    </body>
</html>
