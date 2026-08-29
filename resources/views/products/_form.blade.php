@php
    $isEdit = isset($product);

    $primaryBarcode = $isEdit
        ? $product->barcodes->firstWhere('is_primary', true)?->barcode
        : '';
@endphp

<div class="space-y-6">

    {{-- Kategoriya va o‘lchov birligi --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

        {{-- Kategoriya --}}
        <div>
            <label
                for="category_id"
                class="block text-sm font-medium text-gray-700"
            >
                Kategoriya
                <span class="text-red-600">*</span>
            </label>

            <select
                name="category_id"
                id="category_id"
                required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                       focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option value="">
                    Kategoriyani tanlang
                </option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected(
                            old(
                                'category_id',
                                $product->category_id ?? ''
                            ) == $category->id
                        )
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
            <p class="mt-1 text-sm text-red-600">
                {{ $message }}
            </p>
            @enderror
        </div>

        {{-- O‘lchov birligi --}}
        <div>
            <label
                for="unit_id"
                class="block text-sm font-medium text-gray-700"
            >
                O‘lchov birligi
                <span class="text-red-600">*</span>
            </label>

            <select
                name="unit_id"
                id="unit_id"
                required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                       focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option value="">
                    O‘lchov birligini tanlang
                </option>

                @foreach($units as $unit)
                    <option
                        value="{{ $unit->id }}"
                        @selected(
                            old(
                                'unit_id',
                                $product->unit_id ?? ''
                            ) == $unit->id
                        )
                    >
                        {{ $unit->name }}

                        @if($unit->symbol)
                            ({{ $unit->symbol }})
                        @endif
                    </option>
                @endforeach
            </select>

            @error('unit_id')
            <p class="mt-1 text-sm text-red-600">
                {{ $message }}
            </p>
            @enderror
        </div>

    </div>


    {{-- Mahsulot nomi, kodi va shtrix-kod --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

        {{-- Mahsulot nomi --}}
        <div>
            <label
                for="name"
                class="block text-sm font-medium text-gray-700"
            >
                Mahsulot nomi
                <span class="text-red-600">*</span>
            </label>

            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name', $product->name ?? '') }}"
                required
                autofocus
                placeholder="Masalan: Resistor 10K"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                       focus:border-indigo-500 focus:ring-indigo-500"
            >

            @error('name')
            <p class="mt-1 text-sm text-red-600">
                {{ $message }}
            </p>
            @enderror
        </div>


        {{-- Mahsulot kodi --}}
        <div>
            <label
                for="code"
                class="block text-sm font-medium text-gray-700"
            >
                Mahsulot kodi
                <span class="text-red-600">*</span>
            </label>

            <input
                type="text"
                name="code"
                id="code"
                value="{{ old('code', $product->code ?? '') }}"
                required
                placeholder="Masalan: RES-10K-001"
                class="mt-1 block w-full rounded-md border-gray-300 uppercase
                       shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >

            @error('code')
            <p class="mt-1 text-sm text-red-600">
                {{ $message }}
            </p>
            @enderror
        </div>


        {{-- Shtrix-kod --}}
        <div>
            <label
                for="barcode"
                class="block text-sm font-medium text-gray-700"
            >
                Shtrix-kod
            </label>

            <input
                type="text"
                name="barcode"
                id="barcode"
                value="{{ old('barcode', $primaryBarcode) }}"
                placeholder="Masalan: 4780012345678"
                autocomplete="off"
                inputmode="numeric"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                       focus:border-indigo-500 focus:ring-indigo-500"
            >

            <p class="mt-1 text-xs text-gray-500">
                Kodni qo‘lda kiriting yoki skaner orqali o‘qiting.
            </p>

            @error('barcode')
            <p class="mt-1 text-sm text-red-600">
                {{ $message }}
            </p>
            @enderror
        </div>

    </div>


    {{-- Minimal qoldiq --}}
    <div>
        <label
            for="minimum_quantity"
            class="block text-sm font-medium text-gray-700"
        >
            Minimal qoldiq
            <span class="text-red-600">*</span>
        </label>

        <input
            type="number"
            name="minimum_quantity"
            id="minimum_quantity"
            value="{{ old(
                'minimum_quantity',
                $product->minimum_quantity ?? 0
            ) }}"
            min="0"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-indigo-500 focus:ring-indigo-500"
        >

        <p class="mt-1 text-xs text-gray-500">
            Ombordagi qoldiq shu miqdorga teng yoki undan kam bo‘lsa,
            mahsulot kam qolgan hisoblanadi.
        </p>

        @error('minimum_quantity')
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    {{-- Edit holatida joriy qoldiq --}}
    @if($isEdit)
        <div class="rounded-md border border-blue-200 bg-blue-50 p-4">

            <p class="text-sm text-blue-800">
                Hozirgi qoldiq:

                <strong>
                    {{ number_format(
                        $product->quantity,
                        0,
                        '.',
                        ' '
                    ) }}

                    {{ $product->unit?->symbol ?? $product->unit?->name }}
                </strong>
            </p>

            <p class="mt-1 text-xs text-blue-700">
                Qoldiq mahsulotni tahrirlash sahifasidan
                o‘zgartirilmaydi. U kirim va chiqim operatsiyalari
                orqali boshqariladi.
            </p>

        </div>
    @endif


    {{-- Izoh --}}
    <div>
        <label
            for="description"
            class="block text-sm font-medium text-gray-700"
        >
            Izoh
        </label>

        <textarea
            name="description"
            id="description"
            rows="5"
            placeholder="Mahsulot haqida qo‘shimcha ma’lumot"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-indigo-500 focus:ring-indigo-500"
        >{{ old(
            'description',
            $product->description ?? ''
        ) }}</textarea>

        @error('description')
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    {{-- Faol / faol emas --}}
    <div>
        <label class="inline-flex items-center gap-3">

            <input
                type="checkbox"
                name="is_active"
                value="1"
                class="rounded border-gray-300 text-indigo-600 shadow-sm
                       focus:ring-indigo-500"
                @checked(
                    old(
                        'is_active',
                        $isEdit
                            ? $product->is_active
                            : true
                    )
                )
            >

            <span class="text-sm font-medium text-gray-700">
                Faol mahsulot
            </span>

        </label>

        @error('is_active')
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    {{-- Tugmalar --}}
    <div class="flex items-center gap-3 border-t pt-5">

        <button
            type="submit"
            class="rounded-md bg-indigo-600 px-5 py-2 text-sm font-semibold
                   text-white transition hover:bg-indigo-500"
        >
            {{ $isEdit ? 'Yangilash' : 'Saqlash' }}
        </button>

        <a
            href="{{ route('products.index') }}"
            class="rounded-md bg-gray-200 px-5 py-2 text-sm font-semibold
                   text-gray-700 transition hover:bg-gray-300"
        >
            Bekor qilish
        </a>

    </div>

</div>
