<aside
    id="sidebar"
    class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col
           border-r border-slate-200 bg-white
           lg:translate-x-0"
>
    {{-- Logo --}}
    <div class="flex h-16 items-center border-b border-slate-200 px-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <div
                class="flex h-10 w-10 items-center justify-center rounded-xl
                       bg-indigo-600 text-white shadow-sm shadow-indigo-200"
            >
                <svg
                    class="h-6 w-6"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m3.3 7 8.7 5 8.7-5M12 22V12"
                    />
                </svg>
            </div>

            <div>
                <p class="text-lg font-bold text-slate-900">
                    Omborxona
                </p>

                <p class="text-xs text-slate-500">
                    Warehouse system
                </p>
            </div>
        </a>
    </div>

    {{-- Menu --}}
    <div class="flex-1 overflow-y-auto px-3 py-5">

        {{-- Asosiy --}}
        <p
            class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider
                   text-slate-400"
        >
            Asosiy
        </p>

        <nav class="space-y-1">

            {{-- Dashboard --}}
            <a
                href="{{ route('dashboard') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5
                       text-sm font-medium transition
                       {{ request()->routeIs('dashboard')
                            ? 'bg-indigo-50 text-indigo-700'
                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
            >
                <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 10.5 12 3l9 7.5"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M5 9.5V21h14V9.5M9 21v-6h6v6"
                    />
                </svg>

                <span>Bosh sahifa</span>
            </a>

            {{-- Categories --}}
            <a
                href="{{ route('categories.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5
                       text-sm font-medium transition
                       {{ request()->routeIs('categories.*')
                            ? 'bg-indigo-50 text-indigo-700'
                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
            >
                <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <rect x="3" y="3" width="7" height="7" rx="2"/>
                    <rect x="14" y="3" width="7" height="7" rx="2"/>
                    <rect x="3" y="14" width="7" height="7" rx="2"/>
                    <rect x="14" y="14" width="7" height="7" rx="2"/>
                </svg>

                <span>Kategoriyalar</span>
            </a>

            {{-- Products --}}
            <a
                href="{{ route('products.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5
                       text-sm font-medium transition
                       {{ request()->routeIs('products.*')
                            ? 'bg-indigo-50 text-indigo-700'
                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
            >
                <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m21 8-9-5-9 5 9 5 9-5Z"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m3 8 9 5 9-5M3 12l9 5 9-5M3 16l9 5 9-5"
                    />
                </svg>

                <span>Mahsulotlar</span>
            </a>

            {{-- Units --}}
            <a
                href="#"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5
                       text-sm font-medium transition
                       {{ request()->routeIs('units.*')
                            ? 'bg-indigo-50 text-indigo-700'
                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
            >
                <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 19 19 4M7 4h13v13"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M5 9h4M5 13h2M11 19v-4M15 19v-2"
                    />
                </svg>

                <span>O‘lchov birliklari</span>
            </a>

            {{-- Stock movements --}}
            <a
                href="{{ route('stock-movements.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5
                       text-sm font-medium transition
                       {{ request()->routeIs('stock-movements.*')
                            ? 'bg-indigo-50 text-indigo-700'
                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
            >
                <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M7 7h11l-3-3M17 17H6l3 3"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m18 7-3 3M6 17l3-3"
                    />
                </svg>

                <span>Harakatlar</span>
            </a>

            {{-- Shtrix-kod --}}
            <a
                href="{{ route('barcode-stock.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5
           text-sm font-medium transition
           {{ request()->routeIs('barcode-stock.*')
                ? 'bg-indigo-50 text-indigo-700'
                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
            >
                <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 6v12M7 6v12M10 6v12M14 6v12M17 6v12M20 6v12"
                    />
                </svg>

                <span>Shtrix-kod</span>
            </a>

            {{-- Inventories --}}
            <a
                href="{{ route('inventories.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5
                       text-sm font-medium transition
                       {{ request()->routeIs('inventories.*')
                            ? 'bg-indigo-50 text-indigo-700'
                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
            >
                <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <rect x="3" y="4" width="18" height="16" rx="2"/>

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M8 2v4M16 2v4M3 9h18M8 13h3M8 17h6"
                    />
                </svg>

                <span>Inventarizatsiya</span>
            </a>

        </nav>

        {{-- Hisobotlar --}}
        <p
            class="mb-2 mt-7 px-3 text-xs font-semibold uppercase
                   tracking-wider text-slate-400"
        >
            Hisobotlar
        </p>

        <nav class="space-y-1">

            {{-- Statistics --}}
            <a
                href="#"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5
                       text-sm font-medium text-slate-600 transition
                       hover:bg-slate-100 hover:text-slate-900"
            >
                <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 19V9M10 19V5M16 19v-7M22 19V3"
                    />
                </svg>

                <span>Statistika</span>
            </a>

        </nav>
    </div>

    {{-- User --}}
    <div class="border-t border-slate-200 p-3">
        <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
            <div
                class="flex h-10 w-10 shrink-0 items-center justify-center
                       rounded-full bg-indigo-100 text-sm font-semibold
                       text-indigo-700"
            >
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold text-slate-800">
                    {{ auth()->user()->name }}
                </p>

                <p class="truncate text-xs text-slate-500">
                    {{ auth()->user()->email }}
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    title="Chiqish"
                    class="rounded-lg p-2 text-slate-400 transition
                           hover:bg-white hover:text-red-500"
                >
                    <svg
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M10 17l5-5-5-5M15 12H3M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"
                        />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- Mobile overlay --}}
<div
    id="sidebar-overlay"
    class="pointer-events-none fixed inset-0 z-40 hidden bg-slate-900/50 lg:hidden"
></div>
