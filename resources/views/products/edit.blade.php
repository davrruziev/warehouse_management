<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">
                Mahsulotni tahrirlash
            </h2>

            <a
                href="{{ route('products.show', $product) }}"
                class="rounded-md bg-gray-600 px-4 py-2 text-sm font-semibold
                       text-white hover:bg-gray-500"
            >
                Orqaga
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form
                        action="{{ route('products.update', $product) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PUT')

                        @include('products._form', [
                            'product' => $product
                        ])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
