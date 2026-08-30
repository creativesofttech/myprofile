@props([
    'title' => 'Dashboard',
    'subtitle' => '',
    'current' => 'dashboard',
    'mobileCurrent' => 'about',
    'user',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="business">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} | Admin</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[#070d1b] font-sans text-white">
        <div class="min-h-screen bg-[radial-gradient(circle_at_top,#131c33_0%,#0b1221_45%,#070d1b_100%)]">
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

                if (!sidebar || !main || !toggle) return;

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
            })();
        </script>
    </body>
</html>
