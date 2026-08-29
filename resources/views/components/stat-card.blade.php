@props([
    'title',
    'value' => 0,
    'unit' => 'ta',
    'description' => null,
    'href' => null,
    'linkText' => null,
    'color' => 'indigo',
    'icon' => 'package',
])

@php
    $styles = [
        'indigo' => [
            'icon' => 'bg-indigo-100 text-indigo-600',
            'link' => 'text-indigo-600 hover:text-indigo-700',
            'dot' => 'bg-indigo-500',
        ],
        'emerald' => [
            'icon' => 'bg-emerald-100 text-emerald-600',
            'link' => 'text-emerald-600 hover:text-emerald-700',
            'dot' => 'bg-emerald-500',
        ],
        'blue' => [
            'icon' => 'bg-blue-100 text-blue-600',
            'link' => 'text-blue-600 hover:text-blue-700',
            'dot' => 'bg-blue-500',
        ],
        'orange' => [
            'icon' => 'bg-orange-100 text-orange-600',
            'link' => 'text-orange-600 hover:text-orange-700',
            'dot' => 'bg-orange-500',
        ],
        'green' => [
            'icon' => 'bg-green-100 text-green-600',
            'link' => 'text-green-600 hover:text-green-700',
            'dot' => 'bg-green-500',
        ],
        'red' => [
            'icon' => 'bg-red-100 text-red-600',
            'link' => 'text-red-600 hover:text-red-700',
            'dot' => 'bg-red-500',
        ],
    ];

    $style = $styles[$color] ?? $styles['indigo'];
@endphp

<div
    {{ $attributes->class([
        'group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm',
        'transition duration-300 hover:-translate-y-1 hover:shadow-lg',
    ]) }}
>
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-slate-500">
                {{ $title }}
            </p>

            <div class="mt-2 flex items-end gap-2">
                <p class="text-3xl font-bold tracking-tight text-slate-900">
                    {{ number_format((int) $value) }}
                </p>

                @if ($unit)
                    <span class="pb-1 text-sm text-slate-400">
                        {{ $unit }}
                    </span>
                @endif
            </div>
        </div>

        <div
            class="flex h-14 w-14 shrink-0 items-center justify-center
                   rounded-2xl transition duration-300
                   group-hover:scale-105 {{ $style['icon'] }}"
        >
            @switch($icon)
                @case('category')
                    <svg
                        class="h-7 w-7"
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
                    @break

                @case('ruler')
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
                            d="M4 19 19 4M7 4h13v13"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 9h4M5 13h2M11 19v-4M15 19v-2"
                        />
                    </svg>
                    @break

                @case('warning')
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
                            d="M12 9v4M12 17h.01"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M10.3 3.7 2.5 17.2A2 2 0 0 0 4.2 20h15.6a2 2 0 0 0 1.7-2.8L13.7 3.7a2 2 0 0 0-3.4 0Z"
                        />
                    </svg>
                    @break

                @case('stock-in')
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
                            d="M12 3v12"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m7 10 5 5 5-5"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 21h14"
                        />
                    </svg>
                    @break

                @case('stock-out')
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
                            d="M12 21V9"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m17 14-5-5-5 5"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 3h14"
                        />
                    </svg>
                    @break

                @default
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
                            d="m21 8-9-5-9 5 9 5 9-5Z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m3 8 9 5 9-5M3 12l9 5 9-5M3 16l9 5 9-5"
                        />
                    </svg>
            @endswitch
        </div>
    </div>

    @if ($description)
        <div class="mt-5 flex items-center gap-2 text-sm text-slate-500">
            <span class="h-2 w-2 rounded-full {{ $style['dot'] }}"></span>

            <span>{{ $description }}</span>
        </div>
    @endif

    @if ($href && $linkText)
        <a
            href="{{ $href }}"
            class="mt-5 inline-flex items-center gap-1 text-sm
                   font-semibold transition {{ $style['link'] }}"
        >
            {{ $linkText }}

            <svg
                class="h-4 w-4 transition group-hover:translate-x-1"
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
    @endif
</div>
