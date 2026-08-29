<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">
                Mahsulot chiqimi
            </h2>

            <a
                href="{{ route('products.show', $product) }}"
                class="rounded-lg bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700"
            >
                Orqaga
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-6 rounded-lg bg-white p-6 shadow">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">
                    Mahsulot ma’lumotlari
                </h3>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <span class="text-sm text-gray-500">
                            Mahsulot nomi
                        </span>

                        <p class="font-medium text-gray-900">
                            {{ $product->name }}
                        </p>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500">
                            Mahsulot kodi
                        </span>

                        <p class="font-medium text-gray-900">
                            {{ $product->code }}
                        </p>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500">
                            Joriy qoldiq
                        </span>

                        <p class="font-medium text-gray-900">
                            {{ number_format($product->quantity) }}
                            {{ $product->unit->short_name }}
                        </p>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500">
                            Minimal qoldiq
                        </span>

                        <p class="font-medium text-gray-900">
                            {{ number_format($product->minimum_quantity) }}
                            {{ $product->unit->short_name }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg bg-white p-6 shadow">
                <form
                    method="POST"
                    action="{{ route('products.stock-out.store', $product) }}"
                >
                    @csrf

                    <div class="mb-5">
                        <label
                            for="quantity"
                            class="mb-1 block text-sm font-medium text-gray-700"
                        >
                            Chiqim miqdori
                        </label>

                        <input
                            id="quantity"
                            type="number"
                            name="quantity"
                            value="{{ old('quantity') }}"
                            min="1"
                            max="{{ $product->quantity }}"
                            required
                            autofocus
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"
                        >

                        <p class="mt-1 text-sm text-gray-500">
                            Eng ko‘p chiqarish mumkin:
                            {{ number_format($product->quantity) }}
                            {{ $product->unit->short_name }}
                        </p>

                        @error('quantity')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label
                            for="description"
                            class="mb-1 block text-sm font-medium text-gray-700"
                        >
                            Izoh
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Masalan: Texnik bo‘limga berildi"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"
                        >{{ old('description') }}</textarea>

                        @error('description')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a
                            href="{{ route('products.show', $product) }}"
                            class="rounded-lg bg-gray-200 px-5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300"
                        >
                            Bekor qilish
                        </a>

                        <button
                            type="submit"
                            class="rounded-lg bg-red-600 px-5 py-2 text-sm font-medium text-white hover:bg-red-700"
                        >
                            Chiqim qilish
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
