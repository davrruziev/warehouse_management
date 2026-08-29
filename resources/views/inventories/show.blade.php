<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    {{ $inventory->name }}
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Inventarizatsiya tafsilotlari va mahsulotlarni sanash
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                @if($inventory->isDraft())
                    <form
                        method="POST"
                        action="{{ route('inventories.complete', $inventory) }}"
                        onsubmit="return confirm(
                            'Inventarizatsiyani yakunlaysizmi? Yakunlangandan keyin uni o‘zgartirib bo‘lmaydi.'
                        )"
                    >
                        @csrf

                        <button
                            type="submit"
                            @disabled($countedItems !== $totalItems)
                            class="rounded-md bg-green-600 px-4 py-2
                                   text-sm font-semibold text-white
                                   hover:bg-green-500
                                   disabled:cursor-not-allowed
                                   disabled:bg-gray-400"
                        >
                            Inventarizatsiyani yakunlash
                        </button>
                    </form>
                @endif

                <a
                    href="{{ route('inventories.index') }}"
                    class="rounded-md bg-gray-600 px-4 py-2
                           text-sm font-semibold text-white
                           hover:bg-gray-500"
                >
                    Orqaga
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Muvaffaqiyat xabari --}}
            @if(session('success'))
                <div class="mb-5 rounded-md border border-green-200
                            bg-green-50 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Xatolik xabari --}}
            @if(session('error'))
                <div class="mb-5 rounded-md border border-red-200
                            bg-red-50 p-4 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Validation xatoliklari --}}
            @if($errors->any())
                <div class="mb-5 rounded-md border border-red-200
                            bg-red-50 p-4 text-red-700">
                    <p class="font-semibold">
                        Ma’lumotlarni tekshiring:
                    </p>

                    <ul class="mt-2 list-inside list-disc text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Inventarizatsiya statistikasi --}}
            <div class="mb-6 grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">
                        Holati
                    </p>

                    <div class="mt-3">
                        <span
                            class="rounded-full px-3 py-1 text-sm font-semibold
                                   {{ $inventory->status->badgeClass() }}"
                        >
                            {{ $inventory->status->label() }}
                        </span>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">
                        Boshlagan foydalanuvchi
                    </p>

                    <p class="mt-2 text-lg font-semibold text-gray-900">
                        {{ $inventory->user->name }}
                    </p>
                </div>

                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">
                        Yaratilgan vaqt
                    </p>

                    <p class="mt-2 text-lg font-semibold text-gray-900">
                        {{ $inventory->created_at->format('d.m.Y H:i') }}
                    </p>
                </div>

                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">
                        Farqli mahsulotlar
                    </p>

                    <p
                        @class([
                            'mt-2 text-3xl font-bold',
                            'text-red-600' => $differenceItems > 0,
                            'text-green-600' => $differenceItems === 0,
                        ])
                    >
                        {{ $differenceItems }}
                    </p>
                </div>

            </div>

            {{-- Inventarizatsiya izohi --}}
            @if($inventory->description)
                <div class="mb-6 rounded-xl bg-white p-5 shadow-sm">
                    <h3 class="font-semibold text-gray-800">
                        Inventarizatsiya izohi
                    </h3>

                    <p class="mt-2 whitespace-pre-line text-gray-600">
                        {{ $inventory->description }}
                    </p>
                </div>
            @endif

            {{-- Sanash jarayoni --}}
            <div class="mb-6 rounded-xl bg-white p-6 shadow-sm">
                <div class="mb-3 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Sanash jarayoni
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $countedItems }} / {{ $totalItems }}
                            ta mahsulot sanaldi
                        </p>
                    </div>

                    <span class="text-2xl font-bold text-indigo-600">
                        {{ $progress }}%
                    </span>
                </div>

                <div class="h-3 overflow-hidden rounded-full bg-gray-200">
                    <div
                        class="h-full rounded-full bg-indigo-600
                               transition-all duration-300"
                        style="width: {{ $progress }}%"
                    ></div>
                </div>
            </div>

            {{-- Hamma mahsulot sanalmagan bo‘lsa --}}
            @if($inventory->isDraft() && $countedItems !== $totalItems)
                <div class="mb-6 rounded-md border border-yellow-200
                            bg-yellow-50 p-4 text-yellow-700">
                    Inventarizatsiyani yakunlash uchun barcha mahsulotlarning
                    haqiqiy qoldig‘ini kiritish kerak.
                </div>
            @endif

            {{-- Inventarizatsiya yakunlangan bo‘lsa --}}
            @if($inventory->isCompleted())
                <div class="mb-6 rounded-md border border-green-200
                            bg-green-50 p-4 text-green-700">
                    Inventarizatsiya

                    <strong>
                        {{ $inventory->completed_at?->format('d.m.Y H:i') }}
                    </strong>

                    da yakunlangan. Mahsulot qoldiqlari inventarizatsiya
                    natijalariga muvofiq yangilangan.
                </div>
            @endif

            {{-- Mahsulotlar jadvali --}}
            <div class="overflow-hidden rounded-xl bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Mahsulotlarni sanash
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Haqiqiy miqdorni kiriting va har bir mahsulotni saqlang
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Mahsulot
                            </th>

                            <th class="px-6 py-3 text-left text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Kategoriya
                            </th>

                            <th class="px-6 py-3 text-left text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Tizimdagi qoldiq
                            </th>

                            <th class="px-6 py-3 text-left text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Haqiqiy qoldiq
                            </th>

                            <th class="px-6 py-3 text-left text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Farq
                            </th>

                            <th class="px-6 py-3 text-left text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Izoh
                            </th>

                            <th class="px-6 py-3 text-right text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Amal
                            </th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($inventory->items as $item)
                            @php
                                $formId = 'inventory-item-form-' . $item->id;
                            @endphp

                            <tr class="align-top hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    <a
                                        href="{{ route(
                                                'products.show',
                                                $item->product
                                            ) }}"
                                        class="font-semibold text-indigo-600
                                                   hover:text-indigo-800"
                                    >
                                        {{ $item->product->name }}
                                    </a>

                                    <div class="mt-1 text-sm text-gray-500">
                                        {{ $item->product->code }}
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $item->product->category->name }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                        <span class="font-semibold text-gray-900">
                                            {{ number_format(
                                                $item->system_quantity,
                                                0,
                                                '.',
                                                ' '
                                            ) }}

                                            {{ $item->product->unit->symbol
                                                ?: $item->product->unit->name }}
                                        </span>
                                </td>

                                <td class="px-6 py-4">
                                    <input
                                        form="{{ $formId }}"
                                        type="number"
                                        name="actual_quantity"
                                        value="{{ $item->actual_quantity }}"
                                        min="0"
                                        required
                                        @disabled(! $inventory->isDraft())
                                        class="w-28 rounded-md
                                                   border-gray-300 shadow-sm
                                                   focus:border-indigo-500
                                                   focus:ring-indigo-500
                                                   disabled:bg-gray-100"
                                    >

                                    <div class="mt-1 text-xs text-gray-500">
                                        {{ $item->product->unit->symbol
                                            ?: $item->product->unit->name }}
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    @if(is_null($item->difference))
                                        <span class="text-gray-400">
                                                —
                                            </span>
                                    @elseif($item->difference > 0)
                                        <span class="rounded-full bg-blue-100
                                                         px-3 py-1 text-sm
                                                         font-semibold
                                                         text-blue-700">
                                                +{{ $item->difference }}
                                            </span>
                                    @elseif($item->difference < 0)
                                        <span class="rounded-full bg-red-100
                                                         px-3 py-1 text-sm
                                                         font-semibold
                                                         text-red-700">
                                                {{ $item->difference }}
                                            </span>
                                    @else
                                        <span class="rounded-full
                                                         bg-green-100 px-3 py-1
                                                         text-sm font-semibold
                                                         text-green-700">
                                                0
                                            </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <input
                                        form="{{ $formId }}"
                                        type="text"
                                        name="description"
                                        value="{{ $item->description }}"
                                        placeholder="Izoh..."
                                        @disabled(! $inventory->isDraft())
                                        class="w-48 rounded-md
                                                   border-gray-300 shadow-sm
                                                   focus:border-indigo-500
                                                   focus:ring-indigo-500
                                                   disabled:bg-gray-100"
                                    >
                                </td>

                                <td class="px-6 py-4 text-right">
                                    @if($inventory->isDraft())
                                        <form
                                            id="{{ $formId }}"
                                            method="POST"
                                            action="{{ route(
                                                    'inventories.items.update',
                                                    [$inventory, $item]
                                                ) }}"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="rounded-md
                                                           bg-indigo-600
                                                           px-3 py-2 text-sm
                                                           font-semibold
                                                           text-white
                                                           hover:bg-indigo-500"
                                            >
                                                Saqlash
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-sm text-gray-500">
                                                Yopilgan
                                            </span>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="7"
                                    class="px-6 py-12 text-center
                                               text-gray-500"
                                >
                                    Inventarizatsiyada mahsulotlar mavjud
                                    emas.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
