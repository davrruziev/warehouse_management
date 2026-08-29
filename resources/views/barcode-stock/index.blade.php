<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Shtrix-kod orqali kirim / chiqim
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Mahsulot shtrix-kodini skanerlang yoki qo‘lda kiriting.
            </p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl">

        @if(session('success'))
            <div
                class="mb-6 rounded-xl border border-green-200
                       bg-green-50 px-5 py-4 text-green-700"
            >
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div
                class="mb-6 rounded-xl border border-red-200
                       bg-red-50 px-5 py-4 text-red-700"
            >
                {{ session('error') }}
            </div>
        @endif

        <div
            class="rounded-2xl border border-slate-200
                   bg-white p-8 shadow-sm"
        >
            <div class="text-center">
                <div
                    class="mx-auto flex h-16 w-16 items-center
                           justify-center rounded-2xl bg-indigo-50
                           text-indigo-600"
                >
                    <svg
                        class="h-8 w-8"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path d="M3 5v4M3 15v4M21 5v4M21 15v4"/>
                        <path d="M7 7v10M10 7v10M14 7v10M17 7v10"/>
                    </svg>
                </div>

                <h2 class="mt-4 text-xl font-bold text-slate-900">
                    Shtrix-kodni skanerlang
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Skaner kodni o‘qigandan keyin Enter yuborsa,
                    mahsulot avtomatik qidiriladi.
                </p>
            </div>

            <form
                action="{{ route('barcode-stock.find') }}"
                method="POST"
                class="mt-8"
                id="barcode-form"
            >
                @csrf

                <label
                    for="barcode"
                    class="block text-sm font-medium text-slate-700"
                >
                    Shtrix-kod
                </label>

                <input
                    type="text"
                    name="barcode"
                    id="barcode"
                    value="{{ old('barcode') }}"
                    placeholder="Shtrix-kodni skanerlang..."
                    autocomplete="off"
                    autofocus
                    required
                    class="mt-2 block w-full rounded-xl border-slate-300
                           px-4 py-4 text-lg font-semibold tracking-wider
                           shadow-sm focus:border-indigo-500
                           focus:ring-indigo-500"
                >

                @error('barcode')
                <p class="mt-2 text-sm text-red-600">
                    {{ $message }}
                </p>
                @enderror

                <button
                    type="submit"
                    class="mt-5 w-full rounded-xl bg-indigo-600
                           px-5 py-3 font-semibold text-white
                           transition hover:bg-indigo-500"
                >
                    Mahsulotni topish
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const barcodeInput = document.getElementById('barcode');

            barcodeInput.focus();

            document.addEventListener('click', function () {
                barcodeInput.focus();
            });
        });
    </script>
</x-app-layout>
