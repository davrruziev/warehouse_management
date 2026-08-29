<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Kategoriyani tahrirlash
            </h2>

            <a
                href="{{ route('categories.index') }}"
                class="rounded-md bg-gray-600 px-4 py-2 text-sm font-semibold
                       text-white hover:bg-gray-500"
            >
                Orqaga
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form
                        action="{{ route('categories.update', $category) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PUT')

                        @include('categories._form', [
                            'category' => $category
                        ])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
