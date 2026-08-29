<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Kategoriya ma’lumotlari
            </h2>

            <div class="flex gap-2">
                <a
                    href="{{ route('categories.edit', $category) }}"
                    class="rounded-md bg-yellow-500 px-4 py-2
                           text-sm font-semibold text-white
                           hover:bg-yellow-400"
                >
                    Tahrirlash
                </a>

                <a
                    href="{{ route('categories.index') }}"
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
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <dl class="divide-y divide-gray-200">
                        <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                ID
                            </dt>

                            <dd class="sm:col-span-2">
                                {{ $category->id }}
                            </dd>
                        </div>

                        <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Nomi
                            </dt>

                            <dd class="font-semibold text-gray-900 sm:col-span-2">
                                {{ $category->name }}
                            </dd>
                        </div>

                        <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Izoh
                            </dt>

                            <dd class="whitespace-pre-line sm:col-span-2">
                                {{ $category->description ?: 'Izoh mavjud emas' }}
                            </dd>
                        </div>

                        <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Mahsulotlar soni
                            </dt>

                            <dd class="sm:col-span-2">
                                {{ $category->products_count }} ta
                            </dd>
                        </div>

                        <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Holati
                            </dt>

                            <dd class="sm:col-span-2">
                                @if($category->is_active)
                                    <span
                                        class="inline-flex rounded-full
                                               bg-green-100 px-3 py-1
                                               text-sm font-semibold
                                               text-green-700"
                                    >
                                        Faol
                                    </span>
                                @else
                                    <span
                                        class="inline-flex rounded-full
                                               bg-red-100 px-3 py-1
                                               text-sm font-semibold
                                               text-red-700"
                                    >
                                        Faol emas
                                    </span>
                                @endif
                            </dd>
                        </div>

                        <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Yaratilgan vaqt
                            </dt>

                            <dd class="sm:col-span-2">
                                {{ $category->created_at->format('d.m.Y H:i') }}
                            </dd>
                        </div>

                        <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Yangilangan vaqt
                            </dt>

                            <dd class="sm:col-span-2">
                                {{ $category->updated_at->format('d.m.Y H:i') }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
