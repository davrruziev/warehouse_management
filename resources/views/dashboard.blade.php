<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                    <a
                        href="{{ route('dashboard') }}"
                        class="transition hover:text-indigo-600"
                    >
                        Bosh sahifa
                    </a>

                    <svg
                        class="h-4 w-4"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m9 18 6-6-6-6"
                        />
                    </svg>

                    <span>Dashboard</span>
                </div>

                <h1 class="text-2xl font-bold text-slate-900">
                    Dashboard
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Omborxonadagi umumiy holat va so‘nggi harakatlar.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <div
                    class="hidden items-center gap-2 rounded-xl border
                           border-slate-200 bg-white px-4 py-2.5
                           text-sm text-slate-600 shadow-sm sm:flex"
                >
                    <svg
                        class="h-5 w-5 text-indigo-500"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M16 3v4M8 3v4M3 10h18"/>
                    </svg>

                    {{ now()->format('d.m.Y') }}
                </div>

                <a
                    href="{{ route('products.create') }}"
                    class="inline-flex items-center gap-2 rounded-xl
                           bg-indigo-600 px-4 py-2.5 text-sm font-semibold
                           text-white shadow-sm shadow-indigo-200
                           transition hover:bg-indigo-700"
                >
                    <svg
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 5v14M5 12h14"
                        />
                    </svg>

                    Mahsulot qo‘shish
                </a>
            </div>
        </div>
    </x-slot>

    {{-- Statistika kartalari --}}
{{--    <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">--}}

{{--        --}}{{-- Mahsulotlar --}}
{{--        <div--}}
{{--            class="rounded-2xl border border-slate-200 bg-white p-6--}}
{{--                   shadow-sm transition hover:-translate-y-0.5--}}
{{--                   hover:shadow-md"--}}
{{--        >--}}
{{--            <div class="flex items-center justify-between">--}}
{{--                <div>--}}
{{--                    <p class="text-sm font-medium text-slate-500">--}}
{{--                        Jami mahsulotlar--}}
{{--                    </p>--}}

{{--                    <div class="mt-2 flex items-end gap-2">--}}
{{--                        <p class="text-3xl font-bold text-slate-900">--}}
{{--                            {{ number_format($productsCount ?? 0) }}--}}
{{--                        </p>--}}

{{--                        <span class="pb-1 text-sm text-slate-400">--}}
{{--                            ta--}}
{{--                        </span>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div--}}
{{--                    class="flex h-12 w-12 items-center justify-center--}}
{{--                           rounded-2xl bg-indigo-100 text-indigo-600"--}}
{{--                >--}}
{{--                    <svg--}}
{{--                        class="h-6 w-6"--}}
{{--                        viewBox="0 0 24 24"--}}
{{--                        fill="none"--}}
{{--                        stroke="currentColor"--}}
{{--                        stroke-width="1.8"--}}
{{--                    >--}}
{{--                        <path--}}
{{--                            stroke-linecap="round"--}}
{{--                            stroke-linejoin="round"--}}
{{--                            d="m21 8-9-5-9 5 9 5 9-5Z"--}}
{{--                        />--}}
{{--                        <path--}}
{{--                            stroke-linecap="round"--}}
{{--                            stroke-linejoin="round"--}}
{{--                            d="m3 8 9 5 9-5M3 12l9 5 9-5M3 16l9 5 9-5"--}}
{{--                        />--}}
{{--                    </svg>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <a--}}
{{--                href="{{ route('products.index') }}"--}}
{{--                class="mt-5 inline-flex items-center gap-1 text-sm--}}
{{--                       font-semibold text-indigo-600 hover:text-indigo-700"--}}
{{--            >--}}
{{--                Mahsulotlarni ko‘rish--}}

{{--                <svg--}}
{{--                    class="h-4 w-4"--}}
{{--                    viewBox="0 0 24 24"--}}
{{--                    fill="none"--}}
{{--                    stroke="currentColor"--}}
{{--                    stroke-width="2"--}}
{{--                >--}}
{{--                    <path--}}
{{--                        stroke-linecap="round"--}}
{{--                        stroke-linejoin="round"--}}
{{--                        d="m9 18 6-6-6-6"--}}
{{--                    />--}}
{{--                </svg>--}}
{{--            </a>--}}
{{--        </div>--}}

{{--        --}}{{-- Kategoriyalar --}}
{{--        <div--}}
{{--            class="rounded-2xl border border-slate-200 bg-white p-6--}}
{{--                   shadow-sm transition hover:-translate-y-0.5--}}
{{--                   hover:shadow-md"--}}
{{--        >--}}
{{--            <div class="flex items-center justify-between">--}}
{{--                <div>--}}
{{--                    <p class="text-sm font-medium text-slate-500">--}}
{{--                        Kategoriyalar--}}
{{--                    </p>--}}

{{--                    <div class="mt-2 flex items-end gap-2">--}}
{{--                        <p class="text-3xl font-bold text-slate-900">--}}
{{--                            {{ number_format($categoriesCount ?? 0) }}--}}
{{--                        </p>--}}

{{--                        <span class="pb-1 text-sm text-slate-400">--}}
{{--                            ta--}}
{{--                        </span>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div--}}
{{--                    class="flex h-12 w-12 items-center justify-center--}}
{{--                           rounded-2xl bg-emerald-100 text-emerald-600"--}}
{{--                >--}}
{{--                    <svg--}}
{{--                        class="h-6 w-6"--}}
{{--                        viewBox="0 0 24 24"--}}
{{--                        fill="none"--}}
{{--                        stroke="currentColor"--}}
{{--                        stroke-width="1.8"--}}
{{--                    >--}}
{{--                        <rect x="3" y="3" width="7" height="7" rx="2"/>--}}
{{--                        <rect x="14" y="3" width="7" height="7" rx="2"/>--}}
{{--                        <rect x="3" y="14" width="7" height="7" rx="2"/>--}}
{{--                        <rect x="14" y="14" width="7" height="7" rx="2"/>--}}
{{--                    </svg>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <a--}}
{{--                href="{{ route('categories.index') }}"--}}
{{--                class="mt-5 inline-flex items-center gap-1 text-sm--}}
{{--                       font-semibold text-emerald-600--}}
{{--                       hover:text-emerald-700"--}}
{{--            >--}}
{{--                Kategoriyalarni ko‘rish--}}

{{--                <svg--}}
{{--                    class="h-4 w-4"--}}
{{--                    viewBox="0 0 24 24"--}}
{{--                    fill="none"--}}
{{--                    stroke="currentColor"--}}
{{--                    stroke-width="2"--}}
{{--                >--}}
{{--                    <path--}}
{{--                        stroke-linecap="round"--}}
{{--                        stroke-linejoin="round"--}}
{{--                        d="m9 18 6-6-6-6"--}}
{{--                    />--}}
{{--                </svg>--}}
{{--            </a>--}}
{{--        </div>--}}

{{--        --}}{{-- Birliklar --}}
{{--        <div--}}
{{--            class="rounded-2xl border border-slate-200 bg-white p-6--}}
{{--                   shadow-sm transition hover:-translate-y-0.5--}}
{{--                   hover:shadow-md"--}}
{{--        >--}}
{{--            <div class="flex items-center justify-between">--}}
{{--                <div>--}}
{{--                    <p class="text-sm font-medium text-slate-500">--}}
{{--                        O‘lchov birliklari--}}
{{--                    </p>--}}

{{--                    <div class="mt-2 flex items-end gap-2">--}}
{{--                        <p class="text-3xl font-bold text-slate-900">--}}
{{--                            {{ number_format($unitsCount ?? 0) }}--}}
{{--                        </p>--}}

{{--                        <span class="pb-1 text-sm text-slate-400">--}}
{{--                            ta--}}
{{--                        </span>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div--}}
{{--                    class="flex h-12 w-12 items-center justify-center--}}
{{--                           rounded-2xl bg-blue-100 text-blue-600"--}}
{{--                >--}}
{{--                    <svg--}}
{{--                        class="h-6 w-6"--}}
{{--                        viewBox="0 0 24 24"--}}
{{--                        fill="none"--}}
{{--                        stroke="currentColor"--}}
{{--                        stroke-width="1.8"--}}
{{--                    >--}}
{{--                        <path--}}
{{--                            stroke-linecap="round"--}}
{{--                            stroke-linejoin="round"--}}
{{--                            d="M4 19 19 4M7 4h13v13"--}}
{{--                        />--}}
{{--                        <path--}}
{{--                            stroke-linecap="round"--}}
{{--                            stroke-linejoin="round"--}}
{{--                            d="M5 9h4M5 13h2M11 19v-4M15 19v-2"--}}
{{--                        />--}}
{{--                    </svg>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <a--}}
{{--                href="#"--}}
{{--                class="mt-5 inline-flex items-center gap-1 text-sm--}}
{{--                       font-semibold text-blue-600 hover:text-blue-700"--}}
{{--            >--}}
{{--                Birliklarni ko‘rish--}}

{{--                <svg--}}
{{--                    class="h-4 w-4"--}}
{{--                    viewBox="0 0 24 24"--}}
{{--                    fill="none"--}}
{{--                    stroke="currentColor"--}}
{{--                    stroke-width="2"--}}
{{--                >--}}
{{--                    <path--}}
{{--                        stroke-linecap="round"--}}
{{--                        stroke-linejoin="round"--}}
{{--                        d="m9 18 6-6-6-6"--}}
{{--                    />--}}
{{--                </svg>--}}
{{--            </a>--}}
{{--        </div>--}}

{{--        --}}{{-- Kam qolgan --}}
{{--        <div--}}
{{--            class="rounded-2xl border border-slate-200 bg-white p-6--}}
{{--                   shadow-sm transition hover:-translate-y-0.5--}}
{{--                   hover:shadow-md"--}}
{{--        >--}}
{{--            <div class="flex items-center justify-between">--}}
{{--                <div>--}}
{{--                    <p class="text-sm font-medium text-slate-500">--}}
{{--                        Kam qolgan mahsulotlar--}}
{{--                    </p>--}}

{{--                    <div class="mt-2 flex items-end gap-2">--}}
{{--                        <p class="text-3xl font-bold text-slate-900">--}}
{{--                            {{ number_format($lowStockCount ?? 0) }}--}}
{{--                        </p>--}}

{{--                        <span class="pb-1 text-sm text-slate-400">--}}
{{--                            ta--}}
{{--                        </span>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div--}}
{{--                    class="flex h-12 w-12 items-center justify-center--}}
{{--                           rounded-2xl bg-orange-100 text-orange-600"--}}
{{--                >--}}
{{--                    <svg--}}
{{--                        class="h-6 w-6"--}}
{{--                        viewBox="0 0 24 24"--}}
{{--                        fill="none"--}}
{{--                        stroke="currentColor"--}}
{{--                        stroke-width="1.8"--}}
{{--                    >--}}
{{--                        <path--}}
{{--                            stroke-linecap="round"--}}
{{--                            stroke-linejoin="round"--}}
{{--                            d="M12 9v4M12 17h.01"--}}
{{--                        />--}}
{{--                        <path--}}
{{--                            stroke-linecap="round"--}}
{{--                            stroke-linejoin="round"--}}
{{--                            d="M10.3 3.7 2.5 17.2A2 2 0 0 0 4.2 20h15.6a2 2 0 0 0 1.7-2.8L13.7 3.7a2 2 0 0 0-3.4 0Z"--}}
{{--                        />--}}
{{--                    </svg>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <div class="mt-5 flex items-center gap-2 text-sm text-orange-600">--}}
{{--                <span class="h-2 w-2 rounded-full bg-orange-500"></span>--}}
{{--                Minimal qoldiqqa yetgan mahsulotlar--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        --}}{{-- Bugungi kirim --}}
{{--        <div--}}
{{--            class="rounded-2xl border border-slate-200 bg-white p-6--}}
{{--                   shadow-sm transition hover:-translate-y-0.5--}}
{{--                   hover:shadow-md"--}}
{{--        >--}}
{{--            <div class="flex items-center justify-between">--}}
{{--                <div>--}}
{{--                    <p class="text-sm font-medium text-slate-500">--}}
{{--                        Bugungi kirim--}}
{{--                    </p>--}}

{{--                    <div class="mt-2 flex items-end gap-2">--}}
{{--                        <p class="text-3xl font-bold text-slate-900">--}}
{{--                            {{ number_format($todayIn ?? 0) }}--}}
{{--                        </p>--}}

{{--                        <span class="pb-1 text-sm text-slate-400">--}}
{{--                            dona--}}
{{--                        </span>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div--}}
{{--                    class="flex h-12 w-12 items-center justify-center--}}
{{--                           rounded-2xl bg-green-100 text-green-600"--}}
{{--                >--}}
{{--                    <svg--}}
{{--                        class="h-6 w-6"--}}
{{--                        viewBox="0 0 24 24"--}}
{{--                        fill="none"--}}
{{--                        stroke="currentColor"--}}
{{--                        stroke-width="1.8"--}}
{{--                    >--}}
{{--                        <path--}}
{{--                            stroke-linecap="round"--}}
{{--                            stroke-linejoin="round"--}}
{{--                            d="M12 3v12"--}}
{{--                        />--}}
{{--                        <path--}}
{{--                            stroke-linecap="round"--}}
{{--                            stroke-linejoin="round"--}}
{{--                            d="m7 10 5 5 5-5"--}}
{{--                        />--}}
{{--                        <path--}}
{{--                            stroke-linecap="round"--}}
{{--                            stroke-linejoin="round"--}}
{{--                            d="M5 21h14"--}}
{{--                        />--}}
{{--                    </svg>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <div class="mt-5 flex items-center gap-2 text-sm text-green-600">--}}
{{--                <span class="h-2 w-2 rounded-full bg-green-500"></span>--}}
{{--                Bugun omborga qo‘shilgan--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        --}}{{-- Bugungi chiqim --}}
{{--        <div--}}
{{--            class="rounded-2xl border border-slate-200 bg-white p-6--}}
{{--                   shadow-sm transition hover:-translate-y-0.5--}}
{{--                   hover:shadow-md"--}}
{{--        >--}}
{{--            <div class="flex items-center justify-between">--}}
{{--                <div>--}}
{{--                    <p class="text-sm font-medium text-slate-500">--}}
{{--                        Bugungi chiqim--}}
{{--                    </p>--}}

{{--                    <div class="mt-2 flex items-end gap-2">--}}
{{--                        <p class="text-3xl font-bold text-slate-900">--}}
{{--                            {{ number_format($todayOut ?? 0) }}--}}
{{--                        </p>--}}

{{--                        <span class="pb-1 text-sm text-slate-400">--}}
{{--                            dona--}}
{{--                        </span>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <div--}}
{{--                    class="flex h-12 w-12 items-center justify-center--}}
{{--                           rounded-2xl bg-red-100 text-red-600"--}}
{{--                >--}}
{{--                    <svg--}}
{{--                        class="h-6 w-6"--}}
{{--                        viewBox="0 0 24 24"--}}
{{--                        fill="none"--}}
{{--                        stroke="currentColor"--}}
{{--                        stroke-width="1.8"--}}
{{--                    >--}}
{{--                        <path--}}
{{--                            stroke-linecap="round"--}}
{{--                            stroke-linejoin="round"--}}
{{--                            d="M12 21V9"--}}
{{--                        />--}}
{{--                        <path--}}
{{--                            stroke-linecap="round"--}}
{{--                            stroke-linejoin="round"--}}
{{--                            d="m17 14-5-5-5 5"--}}
{{--                        />--}}
{{--                        <path--}}
{{--                            stroke-linecap="round"--}}
{{--                            stroke-linejoin="round"--}}
{{--                            d="M5 3h14"--}}
{{--                        />--}}
{{--                    </svg>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <div class="mt-5 flex items-center gap-2 text-sm text-red-600">--}}
{{--                <span class="h-2 w-2 rounded-full bg-red-500"></span>--}}
{{--                Bugun ombordan chiqarilgan--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </section>--}}


    <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        <x-stat-card
            title="Jami mahsulotlar"
            :value="$productsCount ?? 0"
            unit="ta"
            icon="package"
            color="indigo"
            :href="route('products.index')"
            link-text="Mahsulotlarni ko‘rish"
        />

        <x-stat-card
            title="Kategoriyalar"
            :value="$categoriesCount ?? 0"
            unit="ta"
            icon="category"
            color="emerald"
            :href="route('categories.index')"
            link-text="Kategoriyalarni ko‘rish"
        />

        <x-stat-card
            title="O‘lchov birliklari"
            :value="$unitsCount ?? 0"
            unit="ta"
            icon="ruler"
            color="blue"
            href="#"
            link-text="Birliklarni ko‘rish"
        />

        <x-stat-card
            title="Kam qolgan mahsulotlar"
            :value="$lowStockCount ?? 0"
            unit="ta"
            icon="warning"
            color="orange"
            description="Minimal qoldiqqa yetgan mahsulotlar"
        />

        <x-stat-card
            title="Bugungi kirim"
            :value="$todayIn ?? 0"
            unit="dona"
            icon="stock-in"
            color="green"
            description="Bugun omborga qo‘shilgan"
        />

        <x-stat-card
            title="Bugungi chiqim"
            :value="$todayOut ?? 0"
            unit="dona"
            icon="stock-out"
            color="red"
            description="Bugun ombordan chiqarilgan"
        />
    </section>
    {{-- Oxirgi harakatlar --}}
    <section
        class="mt-7 overflow-hidden rounded-2xl border border-slate-200
               bg-white shadow-sm"
    >
        <div
            class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5
                   sm:flex-row sm:items-center sm:justify-between"
        >
            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    Oxirgi ombor harakatlari
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Omborda amalga oshirilgan so‘nggi kirim va chiqimlar.
                </p>
            </div>

            <a
                href="#"
                class="inline-flex items-center gap-2 text-sm font-semibold
                       text-indigo-600 hover:text-indigo-700"
            >
                Barchasini ko‘rish

                <svg
                    class="h-4 w-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m9 18 6-6-6-6"
                    />
                </svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-slate-50">
                <tr class="text-left">
                    <th
                        class="px-6 py-4 text-xs font-semibold uppercase
                                   tracking-wider text-slate-500"
                    >
                        Sana
                    </th>

                    <th
                        class="px-6 py-4 text-xs font-semibold uppercase
                                   tracking-wider text-slate-500"
                    >
                        Mahsulot
                    </th>

                    <th
                        class="px-6 py-4 text-xs font-semibold uppercase
                                   tracking-wider text-slate-500"
                    >
                        Turi
                    </th>

                    <th
                        class="px-6 py-4 text-xs font-semibold uppercase
                                   tracking-wider text-slate-500"
                    >
                        Miqdor
                    </th>

                    <th
                        class="px-6 py-4 text-xs font-semibold uppercase
                                   tracking-wider text-slate-500"
                    >
                        Foydalanuvchi
                    </th>
                </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                @forelse ($latestMovements ?? [] as $movement)
                    <tr class="transition hover:bg-slate-50">
                        <td
                            class="whitespace-nowrap px-6 py-4
                                       text-sm text-slate-600"
                        >
                            {{ $movement->created_at->format('d.m.Y H:i') }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-9 w-9 items-center
                                               justify-center rounded-xl
                                               bg-slate-100 text-slate-500"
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
                                            d="m3 8 9 5 9-5M3 12l9 5 9-5"
                                        />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $movement->product?->name ?? '—' }}
                                    </p>

                                    <p class="text-xs text-slate-400">
                                        {{ $movement->product?->part_number ?? 'Part number mavjud emas' }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            @php
                                $isStockIn = in_array(
                                    strtolower(
                                        is_object($movement->type)
                                            ? $movement->type->value
                                            : $movement->type
                                    ),
                                    ['in', 'stock_in', 'kirim']
                                );
                            @endphp

                            <span
                                    @class([
                                        'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold',
                                        'bg-green-100 text-green-700' => $isStockIn,
                                        'bg-red-100 text-red-700' => ! $isStockIn,
                                    ])
                                >
                                    <span
                                        @class([
                                            'h-1.5 w-1.5 rounded-full',
                                            'bg-green-500' => $isStockIn,
                                            'bg-red-500' => ! $isStockIn,
                                        ])
                                    ></span>

                                    {{ $isStockIn ? 'Kirim' : 'Chiqim' }}
                                </span>
                        </td>

                        <td class="px-6 py-4">
                                <span class="text-sm font-bold text-slate-800">
                                    {{ number_format($movement->quantity) }}
                                </span>

                            <span class="ml-1 text-xs text-slate-400">
                                    {{ $movement->product?->unit?->short_name ?? '' }}
                                </span>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div
                                    class="flex h-8 w-8 items-center
                                               justify-center rounded-full
                                               bg-indigo-100 text-xs
                                               font-semibold text-indigo-700"
                                >
                                    {{ strtoupper(
                                        substr(
                                            $movement->user?->name ?? 'U',
                                            0,
                                            1
                                        )
                                    ) }}
                                </div>

                                <span class="text-sm font-medium text-slate-700">
                                        {{ $movement->user?->name ?? '—' }}
                                    </span>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div
                                class="mx-auto flex h-14 w-14 items-center
                                           justify-center rounded-2xl
                                           bg-slate-100 text-slate-400"
                            >
                                <svg
                                    class="h-7 w-7"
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
                            </div>

                            <p class="mt-4 font-semibold text-slate-700">
                                Ombor harakatlari mavjud emas
                            </p>

                            <p class="mt-1 text-sm text-slate-400">
                                Kirim yoki chiqim bajarilganda shu yerda ko‘rinadi.
                            </p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
