<header
    class="fixed left-0 right-0 top-0 z-30 h-16 border-b border-slate-200
           bg-white/95 backdrop-blur lg:left-64"
>
    <div class="flex h-full items-center justify-between px-4 sm:px-6 lg:px-8">

        <div class="flex items-center gap-4">
            <button
                type="button"
                id="sidebar-toggle"
                class="rounded-lg p-2 text-slate-500 transition
                       hover:bg-slate-100 hover:text-slate-900 lg:hidden"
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
                        d="M4 6h16M4 12h16M4 18h16"
                    />
                </svg>
            </button>

            <div>
                <p class="text-sm text-slate-400">
                    Omborxona boshqaruvi
                </p>

                <p class="text-sm font-semibold text-slate-700">
                    {{ auth()->user()->name }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3">

            <button
                type="button"
                class="relative rounded-xl p-2.5 text-slate-500 transition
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
                        d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"
                    />
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M13.73 21a2 2 0 0 1-3.46 0"
                    />
                </svg>

                <span
                    class="absolute right-2 top-2 h-2 w-2 rounded-full
                           bg-red-500 ring-2 ring-white"
                ></span>
            </button>

            <div class="hidden h-8 w-px bg-slate-200 sm:block"></div>

            <div class="flex items-center gap-3">
                <div
                    class="flex h-9 w-9 items-center justify-center rounded-full
                           bg-indigo-100 text-sm font-semibold text-indigo-700"
                >
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="hidden sm:block">
                    <p class="text-sm font-semibold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-slate-500">
                        Administrator
                    </p>
                </div>
            </div>
        </div>
    </div>
</header>
