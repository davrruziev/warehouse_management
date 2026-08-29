<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">
                Mahsulot ma’lumotlari
            </h2>

            <div class="flex gap-2">
                <a
                    href="{{ route('products.edit', $product) }}"
                    class="rounded-md bg-yellow-500 px-4 py-2
                           text-sm font-semibold text-white
                           hover:bg-yellow-400"
                >
                    Tahrirlash
                </a>

                <a
                    href="{{ route('products.index') }}"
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
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Muvaffaqiyat xabari --}}
            @if(session('success'))
                <div
                    class="mb-4 rounded-md border border-green-200
                           bg-green-50 p-4 text-green-700"
                >
                    {{ session('success') }}
                </div>
            @endif

            {{-- Xatolik xabari --}}
            @if(session('error'))
                <div
                    class="mb-4 rounded-md border border-red-200
                           bg-red-50 p-4 text-red-700"
                >
                    {{ session('error') }}
                </div>
            @endif

            {{-- Kirim, chiqim va tarix tugmalari --}}
            <div class="mb-6 flex flex-wrap gap-3">
                <a
                    href="{{ route('products.stock-in.create', $product) }}"
                    class="rounded-md bg-green-600 px-4 py-2
                           text-sm font-semibold text-white
                           hover:bg-green-500"
                >
                    Kirim qilish
                </a>

                <a
                    href="{{ route('products.stock-out.create', $product) }}"
                    class="rounded-md bg-red-600 px-4 py-2
                           text-sm font-semibold text-white
                           hover:bg-red-500"
                >
                    Chiqim qilish
                </a>

                <a
                    href="{{ route('stock-movements.index', [
                        'search' => $product->code
                    ]) }}"
                    class="rounded-md bg-indigo-600 px-4 py-2
                           text-sm font-semibold text-white
                           hover:bg-indigo-500"
                >
                    Harakatlar tarixi
                </a>
            </div>

            {{-- Mahsulot ma’lumotlari --}}
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <dl class="divide-y divide-gray-200">

                        {{-- ID --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                ID
                            </dt>

                            <dd class="sm:col-span-2">
                                {{ $product->id }}
                            </dd>
                        </div>

                        {{-- Mahsulot nomi --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Mahsulot nomi
                            </dt>

                            <dd class="font-semibold text-gray-900 sm:col-span-2">
                                {{ $product->name }}
                            </dd>
                        </div>

                        {{-- Mahsulot kodi --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Mahsulot kodi
                            </dt>

                            <dd class="sm:col-span-2">
                                {{ $product->code }}
                            </dd>
                        </div>

                        {{-- Shtrix-kod --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Shtrix-kod
                            </dt>

                            <dd class="sm:col-span-2">
                                @php
                                    $primaryBarcode = $product
                                        ->barcodes
                                        ->firstWhere('is_primary', true);
                                @endphp

                                @if($primaryBarcode)
                                    <span
                                        class="inline-flex rounded-md bg-slate-100
                                               px-3 py-1 font-mono text-sm
                                               font-semibold tracking-wider
                                               text-slate-800"
                                    >
                                        {{ $primaryBarcode->barcode }}
                                    </span>
                                @else
                                    <span class="text-gray-400">
                                        Shtrix-kod biriktirilmagan
                                    </span>
                                @endif
                            </dd>
                        </div>

                        {{-- Kategoriya --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Kategoriya
                            </dt>

                            <dd class="sm:col-span-2">
                                {{ $product->category->name }}
                            </dd>
                        </div>

                        {{-- O‘lchov birligi --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                O‘lchov birligi
                            </dt>

                            <dd class="sm:col-span-2">
                                {{ $product->unit->name }}

                                @if($product->unit->symbol)
                                    ({{ $product->unit->symbol }})
                                @endif
                            </dd>
                        </div>

                        {{-- Hozirgi qoldiq --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Hozirgi qoldiq
                            </dt>

                            <dd class="sm:col-span-2">
                                <span
                                    @class([
                                        'font-bold',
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
                                </span>
                            </dd>
                        </div>

                        {{-- Minimal qoldiq --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Minimal qoldiq
                            </dt>

                            <dd class="sm:col-span-2">
                                {{ number_format(
                                    $product->minimum_quantity,
                                    0,
                                    '.',
                                    ' '
                                ) }}

                                {{ $product->unit->symbol
                                    ?: $product->unit->name }}
                            </dd>
                        </div>

                        {{-- Qoldiq holati --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Qoldiq holati
                            </dt>

                            <dd class="sm:col-span-2">
                                @if($product->isLowStock())
                                    <span
                                        class="rounded-full bg-red-100
                                               px-3 py-1 text-sm
                                               font-semibold text-red-700"
                                    >
                                        Kam qolgan
                                    </span>
                                @else
                                    <span
                                        class="rounded-full bg-green-100
                                               px-3 py-1 text-sm
                                               font-semibold text-green-700"
                                    >
                                        Yetarli
                                    </span>
                                @endif
                            </dd>
                        </div>

                        {{-- Izoh --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Izoh
                            </dt>

                            <dd class="whitespace-pre-line sm:col-span-2">
                                {{ $product->description ?: 'Izoh mavjud emas' }}
                            </dd>
                        </div>

                        {{-- Holati --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Holati
                            </dt>

                            <dd class="sm:col-span-2">
                                @if($product->is_active)
                                    <span
                                        class="rounded-full bg-green-100
                                               px-3 py-1 text-sm
                                               font-semibold text-green-700"
                                    >
                                        Faol
                                    </span>
                                @else
                                    <span
                                        class="rounded-full bg-red-100
                                               px-3 py-1 text-sm
                                               font-semibold text-red-700"
                                    >
                                        Faol emas
                                    </span>
                                @endif
                            </dd>
                        </div>

                        {{-- Harakatlar soni --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Harakatlar soni
                            </dt>

                            <dd class="sm:col-span-2">
                                {{ $product->stock_movements_count }}
                            </dd>
                        </div>

                        {{-- Yaratilgan vaqt --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Yaratilgan vaqt
                            </dt>

                            <dd class="sm:col-span-2">
                                {{ $product->created_at->format('d.m.Y H:i') }}
                            </dd>
                        </div>

                        {{-- Yangilangan vaqt --}}
                        <div class="grid gap-2 py-4 sm:grid-cols-3">
                            <dt class="font-medium text-gray-500">
                                Yangilangan vaqt
                            </dt>

                            <dd class="sm:col-span-2">
                                {{ $product->updated_at->format('d.m.Y H:i') }}
                            </dd>
                        </div>

                    </dl>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
