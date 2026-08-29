<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Mahsulot topildi
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Kirim yoki chiqim operatsiyasini tanlang.
            </p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl">

        {{-- Xatolik xabari --}}
        @if(session('error'))
            <div
                class="mb-6 rounded-xl border border-red-200
                       bg-red-50 px-5 py-4 text-red-700"
            >
                {{ session('error') }}
            </div>
        @endif

        {{-- Muvaffaqiyat xabari --}}
        @if(session('success'))
            <div
                class="mb-6 rounded-xl border border-green-200
                       bg-green-50 px-5 py-4 text-green-700"
            >
                {{ session('success') }}
            </div>
        @endif

        <div
            class="overflow-hidden rounded-2xl border
                   border-slate-200 bg-white shadow-sm"
        >
            {{-- Mahsulot nomi va qoldiq --}}
            <div class="border-b border-slate-200 p-6">
                <div class="flex flex-col justify-between gap-4 sm:flex-row">
                    <div>
                        <p class="text-sm text-slate-500">
                            Mahsulot
                        </p>

                        <h2 class="mt-1 text-xl font-bold text-slate-900">
                            {{ $product->name }}
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ $product->code }}
                        </p>
                    </div>

                    <div class="sm:text-right">
                        <p class="text-sm text-slate-500">
                            Hozirgi qoldiq
                        </p>

                        <p class="mt-1 text-2xl font-bold text-green-700">
                            {{ number_format(
                                $product->quantity,
                                0,
                                '.',
                                ' '
                            ) }}

                            {{ $product->unit?->symbol
                                ?: $product->unit?->name }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Qo‘shimcha ma’lumotlar --}}
            <div
                class="grid gap-4 border-b border-slate-200
                       p-6 sm:grid-cols-3"
            >
                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-400">
                        Kategoriya
                    </p>

                    <p class="mt-1 font-medium text-slate-700">
                        {{ $product->category?->name ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-400">
                        O‘lchov birligi
                    </p>

                    <p class="mt-1 font-medium text-slate-700">
                        {{ $product->unit?->name ?? '—' }}

                        @if($product->unit?->symbol)
                            ({{ $product->unit->symbol }})
                        @endif
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-400">
                        Shtrix-kod
                    </p>

                    <p class="mt-1 font-mono font-semibold text-slate-700">
                        {{
                            $product->barcodes
                                ->firstWhere('is_primary', true)
                                ?->barcode ?? '—'
                        }}
                    </p>
                </div>
            </div>

            {{-- Operatsiya formasi --}}
            <form
                action="{{ route('barcode-stock.store', $product) }}"
                method="POST"
                class="p-6"
            >
                @csrf

                {{-- Harakat turi --}}
                <div>
                    <p class="text-sm font-semibold text-slate-700">
                        Harakat turi
                    </p>

                    <div class="mt-3 grid gap-3 sm:grid-cols-2">

                        {{-- Kirim --}}
                        <label
                            class="cursor-pointer rounded-xl border
                                   border-green-200 bg-green-50 p-4"
                        >
                            <div class="flex items-center gap-3">
                                <input
                                    type="radio"
                                    name="type"
                                    value="in"
                                    @checked(old('type', 'in') === 'in')
                                    class="text-green-600 focus:ring-green-500"
                                >

                                <div>
                                    <p class="font-semibold text-green-800">
                                        Kirim
                                    </p>

                                    <p class="text-xs text-green-600">
                                        Mahsulot omborga qo‘shiladi
                                    </p>
                                </div>
                            </div>
                        </label>

                        {{-- Chiqim --}}
                        <label
                            class="cursor-pointer rounded-xl border
                                   border-red-200 bg-red-50 p-4"
                        >
                            <div class="flex items-center gap-3">
                                <input
                                    type="radio"
                                    name="type"
                                    value="out"
                                    @checked(old('type') === 'out')
                                    class="text-red-600 focus:ring-red-500"
                                >

                                <div>
                                    <p class="font-semibold text-red-800">
                                        Chiqim
                                    </p>

                                    <p class="text-xs text-red-600">
                                        Mahsulot ombordan chiqariladi
                                    </p>
                                </div>
                            </div>
                        </label>

                    </div>

                    @error('type')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                {{-- Miqdor --}}
                <div class="mt-6">
                    <label
                        for="quantity"
                        class="block text-sm font-medium text-slate-700"
                    >
                        Miqdor
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        name="quantity"
                        id="quantity"
                        min="1"
                        value="{{ old('quantity', 1) }}"
                        required
                        autofocus
                        class="mt-2 block w-full rounded-xl
                               border-slate-300 px-4 py-3 shadow-sm
                               focus:border-indigo-500
                               focus:ring-indigo-500"
                    >

                    @error('quantity')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                {{-- Izoh --}}
                <div class="mt-6">
                    <label
                        for="description"
                        class="block text-sm font-medium text-slate-700"
                    >
                        Izoh
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="3"
                        placeholder="Ixtiyoriy izoh..."
                        class="mt-2 block w-full rounded-xl
                               border-slate-300 shadow-sm
                               focus:border-indigo-500
                               focus:ring-indigo-500"
                    >{{ old('description') }}</textarea>

                    @error('description')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                {{-- Tugmalar --}}
                <div
                    class="mt-7 flex flex-col gap-3 border-t
                           border-slate-200 pt-6 sm:flex-row"
                >
                    <button
                        type="submit"
                        class="rounded-xl bg-indigo-600 px-6 py-3
                               text-sm font-semibold text-white
                               hover:bg-indigo-500"
                    >
                        Operatsiyani saqlash
                    </button>

                    <a
                        href="{{ route('barcode-stock.index') }}"
                        class="rounded-xl border border-slate-300
                               px-6 py-3 text-center text-sm
                               font-semibold text-slate-700
                               hover:bg-slate-50"
                    >
                        Boshqa kodni skanerlash
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
