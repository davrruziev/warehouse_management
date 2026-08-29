<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Inventarizatsiyalar
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Ombordagi haqiqiy va tizimdagi qoldiqlarni solishtirish
                </p>
            </div>

            <a
                href="{{ route('inventories.create') }}"
                class="rounded-md bg-indigo-600 px-4 py-2
                       text-sm font-semibold text-white
                       hover:bg-indigo-500"
            >
                Yangi inventarizatsiya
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

            <div class="mb-6 rounded-xl bg-white p-5 shadow-sm">
                <form
                    method="GET"
                    action="{{ route('inventories.index') }}"
                    class="grid grid-cols-1 gap-4 md:grid-cols-4"
                >
                    <div class="md:col-span-2">
                        <label
                            for="search"
                            class="mb-1 block text-sm font-medium text-gray-700"
                        >
                            Qidirish
                        </label>

                        <input
                            id="search"
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Nomi yoki izohi..."
                            class="w-full rounded-md border-gray-300
                                   shadow-sm focus:border-indigo-500
                                   focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label
                            for="status"
                            class="mb-1 block text-sm font-medium text-gray-700"
                        >
                            Holati
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="w-full rounded-md border-gray-300
                                   shadow-sm focus:border-indigo-500
                                   focus:ring-indigo-500"
                        >
                            <option value="">
                                Barchasi
                            </option>

                            @foreach($statuses as $inventoryStatus)
                                <option
                                    value="{{ $inventoryStatus->value }}"
                                    @selected(
                                        $status === $inventoryStatus->value
                                    )
                                >
                                    {{ $inventoryStatus->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-end gap-2">
                        <button
                            type="submit"
                            class="rounded-md bg-indigo-600 px-4 py-2
                                   text-sm font-semibold text-white
                                   hover:bg-indigo-500"
                        >
                            Qidirish
                        </button>

                        <a
                            href="{{ route('inventories.index') }}"
                            class="rounded-md bg-gray-200 px-4 py-2
                                   text-sm font-semibold text-gray-700
                                   hover:bg-gray-300"
                        >
                            Tozalash
                        </a>
                    </div>
                </form>
            </div>

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Inventarizatsiya
                            </th>

                            <th class="px-6 py-3 text-left text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Holati
                            </th>

                            <th class="px-6 py-3 text-left text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Mahsulotlar
                            </th>

                            <th class="px-6 py-3 text-left text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Sanalgan
                            </th>

                            <th class="px-6 py-3 text-left text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Farqli
                            </th>

                            <th class="px-6 py-3 text-left text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Foydalanuvchi
                            </th>

                            <th class="px-6 py-3 text-left text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Sana
                            </th>

                            <th class="px-6 py-3 text-right text-xs
                                           font-semibold uppercase
                                           tracking-wider text-gray-600">
                                Amal
                            </th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($inventories as $inventory)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900">
                                        {{ $inventory->name }}
                                    </div>

                                    <div class="mt-1 max-w-xs truncate
                                                    text-sm text-gray-500">
                                        {{ $inventory->description
                                            ?: 'Izoh mavjud emas' }}
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                        <span
                                            class="rounded-full px-3 py-1
                                                   text-xs font-semibold
                                                   {{ $inventory->status
                                                       ->badgeClass() }}"
                                        >
                                            {{ $inventory->status->label() }}
                                        </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4
                                               text-sm text-gray-700">
                                    {{ $inventory->items_count }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4
                                               text-sm text-gray-700">
                                    {{ $inventory->counted_items_count }}
                                    /
                                    {{ $inventory->items_count }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    @if(
                                        $inventory
                                            ->difference_items_count > 0
                                    )
                                        <span class="font-semibold
                                                         text-red-600">
                                                {{
                                                    $inventory
                                                        ->difference_items_count
                                                }}
                                            </span>
                                    @else
                                        <span class="font-semibold
                                                         text-green-600">
                                                0
                                            </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4
                                               text-sm text-gray-700">
                                    {{ $inventory->user->name }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4
                                               text-sm text-gray-600">
                                    {{
                                        $inventory->created_at
                                            ->format('d.m.Y H:i')
                                    }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4
                                               text-right">
                                    <a
                                        href="{{ route(
                                                'inventories.show',
                                                $inventory
                                            ) }}"
                                        class="rounded-md bg-indigo-600
                                                   px-3 py-2 text-sm
                                                   font-semibold text-white
                                                   hover:bg-indigo-500"
                                    >
                                        Ko‘rish
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="8"
                                    class="px-6 py-10 text-center
                                               text-gray-500"
                                >
                                    Inventarizatsiyalar topilmadi.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if($inventories->hasPages())
                    <div class="border-t border-gray-200 px-6 py-4">
                        {{ $inventories->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
