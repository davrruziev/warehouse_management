<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Kategoriyalar
            </h2>

            <a
                href="{{ route('categories.create') }}"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold
                       text-white shadow-sm hover:bg-indigo-500"
            >
                + Kategoriya qo‘shish
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div
                    class="mb-4 rounded-md border border-green-200
                           bg-green-50 p-4 text-green-700"
                >
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div
                    class="mb-4 rounded-md border border-red-200
                           bg-red-50 p-4 text-red-700"
                >
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form
                        action="{{ route('categories.index') }}"
                        method="GET"
                        class="flex flex-col gap-3 sm:flex-row"
                    >
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Kategoriya nomi bo‘yicha qidirish..."
                            class="block w-full rounded-md border-gray-300
                                   shadow-sm focus:border-indigo-500
                                   focus:ring-indigo-500"
                        >

                        <button
                            type="submit"
                            class="rounded-md bg-indigo-600 px-5 py-2
                                   text-sm font-semibold text-white
                                   hover:bg-indigo-500"
                        >
                            Qidirish
                        </button>

                        @if($search !== '')
                            <a
                                href="{{ route('categories.index') }}"
                                class="rounded-md bg-gray-200 px-5 py-2
                                       text-center text-sm font-semibold
                                       text-gray-700 hover:bg-gray-300"
                            >
                                Tozalash
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-xs
                                           font-medium uppercase tracking-wider
                                           text-gray-500"
                            >
                                №
                            </th>

                            <th
                                class="px-6 py-3 text-left text-xs
                                           font-medium uppercase tracking-wider
                                           text-gray-500"
                            >
                                Nomi
                            </th>

                            <th
                                class="px-6 py-3 text-left text-xs
                                           font-medium uppercase tracking-wider
                                           text-gray-500"
                            >
                                Mahsulotlar
                            </th>

                            <th
                                class="px-6 py-3 text-left text-xs
                                           font-medium uppercase tracking-wider
                                           text-gray-500"
                            >
                                Holati
                            </th>

                            <th
                                class="px-6 py-3 text-left text-xs
                                           font-medium uppercase tracking-wider
                                           text-gray-500"
                            >
                                Sana
                            </th>

                            <th
                                class="px-6 py-3 text-right text-xs
                                           font-medium uppercase tracking-wider
                                           text-gray-500"
                            >
                                Amallar
                            </th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($categories as $category)
                            <tr>
                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">
                                        {{ $category->name }}
                                    </div>

                                    @if($category->description)
                                        <div class="mt-1 max-w-md truncate text-sm text-gray-500">
                                            {{ $category->description }}
                                        </div>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    {{ $category->products_count }} ta
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    @if($category->is_active)
                                        <span
                                            class="inline-flex rounded-full
                                                       bg-green-100 px-3 py-1
                                                       text-xs font-semibold
                                                       text-green-700"
                                        >
                                                Faol
                                            </span>
                                    @else
                                        <span
                                            class="inline-flex rounded-full
                                                       bg-red-100 px-3 py-1
                                                       text-xs font-semibold
                                                       text-red-700"
                                        >
                                                Faol emas
                                            </span>
                                    @endif
                                </td>

                                <td
                                    class="whitespace-nowrap px-6 py-4
                                               text-sm text-gray-500"
                                >
                                    {{ $category->created_at->format('d.m.Y') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a
                                            href="{{ route('categories.show', $category) }}"
                                            class="rounded-md bg-blue-100
                                                       px-3 py-2 text-xs
                                                       font-semibold text-blue-700
                                                       hover:bg-blue-200"
                                        >
                                            Ko‘rish
                                        </a>

                                        <a
                                            href="{{ route('categories.edit', $category) }}"
                                            class="rounded-md bg-yellow-100
                                                       px-3 py-2 text-xs
                                                       font-semibold text-yellow-700
                                                       hover:bg-yellow-200"
                                        >
                                            Tahrirlash
                                        </a>

                                        <form
                                            action="{{ route('categories.destroy', $category) }}"
                                            method="POST"
                                            onsubmit="return confirm(
                                                    'Kategoriyani o‘chirmoqchimisiz?'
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
                                    colspan="6"
                                    class="px-6 py-12 text-center text-gray-500"
                                >
                                    @if($search !== '')
                                        Qidiruv bo‘yicha kategoriya topilmadi.
                                    @else
                                        Hozircha kategoriyalar mavjud emas.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if($categories->hasPages())
                    <div class="border-t bg-white px-6 py-4">
                        {{ $categories->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
