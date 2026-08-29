<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">
                Mahsulotlar
            </h2>

            <a
                href="{{ route('products.create') }}"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold
                       text-white hover:bg-indigo-500"
            >
                + Mahsulot qo‘shish
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded-md border border-green-200
                            bg-green-50 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded-md border border-red-200
                            bg-red-50 p-4 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form
                        action="{{ route('products.index') }}"
                        method="GET"
                        class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5"
                    >
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Nomi yoki kodi..."
                            class="rounded-md border-gray-300 shadow-sm
                                   focus:border-indigo-500 focus:ring-indigo-500
                                   lg:col-span-2"
                        >

                        <select
                            name="category_id"
                            class="rounded-md border-gray-300 shadow-sm
                                   focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Barcha kategoriyalar</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected($categoryId === $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        <select
                            name="unit_id"
                            class="rounded-md border-gray-300 shadow-sm
                                   focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Barcha birliklar</option>

                            @foreach($units as $unit)
                                <option
                                    value="{{ $unit->id }}"
                                    @selected($unitId === $unit->id)
                                >
                                    {{ $unit->name }}
                                </option>
                            @endforeach
                        </select>

                        <select
                            name="status"
                            class="rounded-md border-gray-300 shadow-sm
                                   focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Barcha holatlar</option>

                            <option
                                value="active"
                                @selected($status === 'active')
                            >
                                Faol
                            </option>

                            <option
                                value="inactive"
                                @selected($status === 'inactive')
                            >
                                Faol emas
                            </option>
                        </select>

                        <select
                            name="stock_status"
                            class="rounded-md border-gray-300 shadow-sm
                                   focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Barcha qoldiqlar</option>

                            <option
                                value="low"
                                @selected($stockStatus === 'low')
                            >
                                Kam qolgan
                            </option>
                        </select>

                        <div class="flex gap-2 lg:col-span-5">
                            <button
                                type="submit"
                                class="rounded-md bg-indigo-600 px-5 py-2
                                       text-sm font-semibold text-white
                                       hover:bg-indigo-500"
                            >
                                Filtrlash
                            </button>

                            <a
                                href="{{ route('products.index') }}"
                                class="rounded-md bg-gray-200 px-5 py-2
                                       text-sm font-semibold text-gray-700
                                       hover:bg-gray-300"
                            >
                                Tozalash
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs
                                           font-semibold uppercase text-gray-500">
                                №
                            </th>

                            <th class="px-5 py-3 text-left text-xs
                                           font-semibold uppercase text-gray-500">
                                Mahsulot
                            </th>

                            <th class="px-5 py-3 text-left text-xs
                                           font-semibold uppercase text-gray-500">
                                Kategoriya
                            </th>

                            <th class="px-5 py-3 text-left text-xs
                                           font-semibold uppercase text-gray-500">
                                Birlik
                            </th>

                            <th class="px-5 py-3 text-left text-xs
                                           font-semibold uppercase text-gray-500">
                                Qoldiq
                            </th>

                            <th class="px-5 py-3 text-left text-xs
                                           font-semibold uppercase text-gray-500">
                                Holati
                            </th>

                            <th class="px-5 py-3 text-right text-xs
                                           font-semibold uppercase text-gray-500">
                                Amallar
                            </th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($products as $product)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-4 text-sm">
                                    {{ $products->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-semibold text-gray-900">
                                        {{ $product->name }}
                                    </div>

                                    <div class="text-sm text-gray-500">
                                        {{ $product->code }}
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm">
                                    {{ $product->category->name }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm">
                                    {{ $product->unit->symbol
                                        ?: $product->unit->name }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <div
                                        @class([
                                            'font-semibold',
                                            'text-red-600' => $product->isLowStock(),
                                            'text-green-700' => ! $product->isLowStock(),
                                        ])
                                    >
                                        {{ number_format(
                                            $product->quantity,
                                            0,
                                            '.',
                                            ' '
                                        ) }}

                                        {{ $product->unit->symbol
                                            ?: $product->unit->name }}
                                    </div>

                                    <div class="text-xs text-gray-500">
                                        Minimum:
                                        {{ $product->minimum_quantity }}
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    @if($product->is_active)
                                        <span class="rounded-full bg-green-100
                                                         px-3 py-1 text-xs
                                                         font-semibold text-green-700">
                                                Faol
                                            </span>
                                    @else
                                        <span class="rounded-full bg-red-100
                                                         px-3 py-1 text-xs
                                                         font-semibold text-red-700">
                                                Faol emas
                                            </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a
                                            href="{{ route(
                                                    'products.show',
                                                    $product
                                                ) }}"
                                            class="rounded-md bg-blue-100
                                                       px-3 py-2 text-xs
                                                       font-semibold text-blue-700
                                                       hover:bg-blue-200"
                                        >
                                            Ko‘rish
                                        </a>

                                        <a
                                            href="{{ route(
                                                    'products.edit',
                                                    $product
                                                ) }}"
                                            class="rounded-md bg-yellow-100
                                                       px-3 py-2 text-xs
                                                       font-semibold text-yellow-700
                                                       hover:bg-yellow-200"
                                        >
                                            Tahrirlash
                                        </a>

                                        <form
                                            action="{{ route(
                                                    'products.destroy',
                                                    $product
                                                ) }}"
                                            method="POST"
                                            onsubmit="return confirm(
                                                    'Mahsulotni o‘chirmoqchimisiz?'
                                                )"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="rounded-md bg-red-100
                                                           px-3 py-2 text-xs
                                                           font-semibold text-red-700
                                                           hover:bg-red-200"
                                            >
                                                O‘chirish
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="7"
                                    class="px-6 py-12 text-center text-gray-500"
                                >
                                    Mahsulotlar topilmadi.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if($products->hasPages())
                    <div class="border-t px-6 py-4">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
