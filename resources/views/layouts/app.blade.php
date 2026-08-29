
    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        {{ config('app.name', 'Omborxona') }}
    </title>

    <link
        rel="preconnect"
        href="https://fonts.bunny.net"
    >

    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap"
        rel="stylesheet"
    >

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="bg-slate-50 font-sans text-slate-900 antialiased">

<div class="min-h-screen">
    <x-sidebar />

    <x-topbar />

    <main class="min-h-screen pt-16 lg:pl-64">

        @isset($header)
            <div class="border-b border-slate-200 bg-white">
                <div class="px-4 py-6 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </div>
        @endisset

        <div class="p-4 sm:p-6 lg:p-8">
            {{ $slot }}
        </div>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const toggle = document.getElementById('sidebar-toggle');

        if (!sidebar || !overlay) {
            return;
        }

        const openSidebar = () => {
            sidebar.classList.remove('-translate-x-full');

            overlay.classList.remove(
                'hidden',
                'pointer-events-none'
            );

            overlay.classList.add('pointer-events-auto');
        };

        const closeSidebar = () => {
            sidebar.classList.add('-translate-x-full');

            overlay.classList.add(
                'hidden',
                'pointer-events-none'
            );

            overlay.classList.remove('pointer-events-auto');
        };

        if (toggle) {
            toggle.addEventListener('click', (event) => {
                event.preventDefault();
                openSidebar();
            });
        }

        overlay.addEventListener('click', closeSidebar);

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                overlay.classList.add(
                    'hidden',
                    'pointer-events-none'
                );

                overlay.classList.remove('pointer-events-auto');
            }
        });
    });
</script>
</body>
</html>
