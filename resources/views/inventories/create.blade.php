<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Yangi inventarizatsiya
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Ombordagi mahsulotlarning haqiqiy qoldig‘ini sanashni boshlash
                </p>
            </div>

            <a
                href="{{ route('inventories.index') }}"
                class="rounded-md bg-gray-600 px-4 py-2
                       text-sm font-semibold text-white
                       hover:bg-gray-500"
            >
                Orqaga
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            @if($errors->any())
                <div class="mb-5 rounded-md border border-red-200
                            bg-red-50 p-4 text-red-700">
                    <p class="font-semibold">
                        Ma’lumotlarni tekshiring:
                    </p>

                    <ul class="mt-2 list-inside list-disc text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-6 rounded-xl border border-indigo-200
                        bg-indigo-50 p-5">
                <p class="text-sm text-indigo-700">
                    Inventarizatsiya boshlanganda barcha faol mahsulotlarning
                    tizimdagi joriy qoldig‘i nusxalanadi.
                </p>

                <p class="mt-2 text-lg font-bold text-indigo-900">
                    Faol mahsulotlar:
                    {{ number_format($activeProductsCount) }} ta
                </p>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <form
                    method="POST"
                    action="{{ route('inventories.store') }}"
                >
                    @csrf

                    <div class="mb-5">
                        <label
                            for="name"
                            class="mb-1 block text-sm font-medium text-gray-700"
                        >
                            Inventarizatsiya nomi
                        </label>

                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            placeholder="Masalan: 2026-yil iyul inventarizatsiyasi"
                            class="w-full rounded-md border-gray-300
                                   shadow-sm focus:border-indigo-500
                                   focus:ring-indigo-500"
                        >

                        @error('name')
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
                            rows="5"
                            placeholder="Inventarizatsiya sababi yoki qo‘shimcha ma’lumot..."
                            class="w-full rounded-md border-gray-300
                                   shadow-sm focus:border-indigo-500
                                   focus:ring-indigo-500"
                        >{{ old('description') }}</textarea>

                        @error('description')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a
                            href="{{ route('inventories.index') }}"
                            class="rounded-md bg-gray-200 px-5 py-2
                                   text-sm font-semibold text-gray-700
                                   hover:bg-gray-300"
                        >
                            Bekor qilish
                        </a>

                        <button
                            type="submit"
                            @disabled($activeProductsCount === 0)
                            class="rounded-md bg-indigo-600 px-5 py-2
                                   text-sm font-semibold text-white
                                   hover:bg-indigo-500
                                   disabled:cursor-not-allowed
                                   disabled:bg-gray-400"
                        >
                            Inventarizatsiyani boshlash
                        </button>
                    </div>
                </form>
            </div>

            @if($activeProductsCount === 0)
                <div class="mt-4 rounded-md border border-yellow-200
                            bg-yellow-50 p-4 text-yellow-700">
                    Faol mahsulot mavjud emas. Avval mahsulot qo‘shing.
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
