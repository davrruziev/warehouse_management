<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                {{ auth()->user()->isAdmin()
                    ? 'Ombor harakatlari'
                    : 'Mening olgan mahsulotlarim' }}
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                {{ auth()->user()->isAdmin()
                    ? 'Barcha kirim va chiqim operatsiyalari.'
                    : 'Sizga ombordan berilgan mahsulotlar tarixi.' }}
            </p>
        </div>
    </x-slot>

    {{-- Statistikalar --}}
    <div
        @class([
            'grid gap-5',
            'sm:grid-cols-2' => auth()->user()->isAdmin(),
            'sm:grid-cols-1' => ! auth()->user()->isAdmin(),
        ])
    >
        @if (auth()->user()->isAdmin())
            <div
                class="rounded-2xl border border-slate-200
                       bg-white p-6 shadow-sm"
            >
                <p class="text-sm text-slate-500">
                    Jami kirim
                </p>

                <div class="mt-2 flex items-end gap-2">
                    <span class="text-3xl font-bold text-green-600">
                        {{ $totalIn }}
                    </span>

                    <span class="pb-1 text-sm text-slate-400">
                        birlik
                    </span>
                </div>
            </div>
        @endif

        <div
            class="rounded-2xl border border-slate-200
                   bg-white p-6 shadow-sm"
        >
            <p class="text-sm text-slate-500">
                {{ auth()->user()->isAdmin()
                    ? 'Jami chiqim'
                    : 'Men olgan jami mahsulot' }}
            </p>

            <div class="mt-2 flex items-end gap-2">
                <span class="text-3xl font-bold text-red-600">
                    {{ $totalOut }}
                </span>

                <span class="pb-1 text-sm text-slate-400">
                    birlik
                </span>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div
        class="mt-6 rounded-2xl border border-slate-200
               bg-white p-5 shadow-sm"
    >
        <form
            action="{{ route('stock-movements.index') }}"
            method="GET"
            class="grid gap-4 lg:grid-cols-5"
        >
            <div class="lg:col-span-2">
                <label
                    for="search"
                    class="mb-2 block text-sm font-medium text-slate-700"
                >
                    Mahsulot qidirish
                </label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Nomi yoki kodi..."
                    class="w-full rounded-xl border-slate-300
                           focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>

            <div>
                <label
                    for="type"
                    class="mb-2 block text-sm font-medium text-slate-700"
                >
                    Harakat turi
                </label>

                @if (auth()->user()->isAdmin())
                    <select
                        id="type"
                        name="type"
                        class="w-full rounded-xl border-slate-300
                               focus:border-indigo-500
                               focus:ring-indigo-500"
                    >
                        <option value="">
                            Barchasi
                        </option>

                        <option
                            value="in"
                            @selected($type === 'in')
                        >
                            Kirim
                        </option>

                        <option
                            value="out"
                            @selected($type === 'out')
                        >
                            Chiqim
                        </option>
                    </select>
                @else
                    <input
                        type="hidden"
                        name="type"
                        value="out"
                    >

                    <div
                        class="rounded-xl border border-slate-300
                               bg-slate-50 px-4 py-2.5
                               text-sm text-slate-600"
                    >
                        Chiqim
                    </div>
                @endif
            </div>

            <div>
                <label
                    for="date_from"
                    class="mb-2 block text-sm font-medium text-slate-700"
                >
                    Boshlanish sanasi
                </label>

                <input
                    type="date"
                    id="date_from"
                    name="date_from"
                    value="{{ $dateFrom }}"
                    class="w-full rounded-xl border-slate-300
                           focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>

            <div>
                <label
                    for="date_to"
                    class="mb-2 block text-sm font-medium text-slate-700"
                >
                    Tugash sanasi
                </label>

                <input
                    type="date"
                    id="date_to"
                    name="date_to"
                    value="{{ $dateTo }}"
                    class="w-full rounded-xl border-slate-300
                           focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>

            <div class="flex items-end gap-3 lg:col-span-5">
                <button
                    type="submit"
                    class="rounded-xl bg-indigo-600 px-5 py-2.5
                           text-sm font-semibold text-white
                           hover:bg-indigo-700"
                >
                    Filtrlash
                </button>

                <a
                    href="{{ route('stock-movements.index') }}"
                    class="rounded-xl border border-slate-300
                           px-5 py-2.5 text-sm font-semibold
                           text-slate-700 hover:bg-slate-50"
                >
                    Tozalash
                </a>
            </div>
        </form>
    </div>

    {{-- Harakatlar jadvali --}}
    <div
        class="mt-6 overflow-hidden rounded-2xl
               border border-slate-200 bg-white shadow-sm"
    >
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-slate-50">
                <tr>
                    <th
                        class="px-6 py-4 text-left text-xs
                                   font-semibold uppercase text-slate-500"
                    >
                        Sana
                    </th>

                    <th
                        class="px-6 py-4 text-left text-xs
                                   font-semibold uppercase text-slate-500"
                    >
                        Mahsulot
                    </th>

                    @if (auth()->user()->isAdmin())
                        <th
                            class="px-6 py-4 text-left text-xs
                                       font-semibold uppercase text-slate-500"
                        >
                            Turi
                        </th>
                    @endif

                    <th
                        class="px-6 py-4 text-left text-xs
                                   font-semibold uppercase text-slate-500"
                    >
                        Miqdor
                    </th>

                    <th
                        class="px-6 py-4 text-left text-xs
                                   font-semibold uppercase text-slate-500"
                    >
                        Oldingi qoldiq
                    </th>

                    <th
                        class="px-6 py-4 text-left text-xs
                                   font-semibold uppercase text-slate-500"
                    >
                        Keyingi qoldiq
                    </th>

                    @if (auth()->user()->isAdmin())
                        <th
                            class="px-6 py-4 text-left text-xs
                                       font-semibold uppercase text-slate-500"
                        >
                            Foydalanuvchi
                        </th>
                    @endif
                </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                @forelse ($movements as $movement)
                    <tr class="hover:bg-slate-50">
                        <td
                            class="whitespace-nowrap px-6 py-4
                                       text-sm text-slate-500"
                        >
                            {{ $movement->created_at->format('d.m.Y H:i') }}
                        </td>

                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-800">
                                {{ $movement->product?->name ?? '—' }}
                            </p>

                            <p class="text-xs text-slate-400">
                                {{ $movement->product?->code }}
                            </p>
                        </td>

                        @if (auth()->user()->isAdmin())
                            <td class="px-6 py-4">
        <span
            @class([
                'inline-flex rounded-full px-3 py-1 text-xs font-semibold',
                'bg-green-100 text-green-700'
                    => $movement->type === \App\Enums\StockMovementType::IN,
                'bg-red-100 text-red-700'
                    => $movement->type === \App\Enums\StockMovementType::OUT,
            ])
        >
            {{ $movement->type === \App\Enums\StockMovementType::IN
                ? 'Kirim'
                : 'Chiqim' }}
        </span>
                            </td>
                        @endif

                        <td class="px-6 py-4">
                                <span class="font-semibold text-slate-800">
                                    {{ $movement->quantity }}
                                </span>

                            <span class="text-sm text-slate-400">
                                    {{ $movement->product?->unit?->symbol }}
                                </span>
                        </td>

                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $movement->quantity_before }}
                        </td>

                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $movement->quantity_after }}
                        </td>

                        @if (auth()->user()->isAdmin())
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-700">
                                    {{ $movement->user?->name ?? '—' }}
                                </p>

                                <p class="text-xs text-slate-400">
                                    {{ $movement->user?->email }}
                                </p>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td
                            colspan="{{ auth()->user()->isAdmin() ? 7 : 5 }}"
                            class="px-6 py-12 text-center
                                       text-sm text-slate-500"
                        >
                            {{ auth()->user()->isAdmin()
                                ? 'Ombor harakatlari mavjud emas.'
                                : 'Sizga hali mahsulot berilmagan.' }}
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($movements->hasPages())
            <div class="border-t border-slate-200 px-6 py-4">
                {{ $movements->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
