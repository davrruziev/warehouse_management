@php
    $isEdit = isset($category);
@endphp

<div class="space-y-6">
    <div>
        <label
            for="name"
            class="block text-sm font-medium text-gray-700"
        >
            Kategoriya nomi
            <span class="text-red-600">*</span>
        </label>

        <input
            type="text"
            name="name"
            id="name"
            value="{{ old('name', $category->name ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="Masalan: Resistors"
            required
            autofocus
        >

        @error('name')
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>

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
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="Kategoriya haqida qo‘shimcha ma’lumot"
        >{{ old('description', $category->description ?? '') }}</textarea>

        @error('description')
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>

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
                        $isEdit ? $category->is_active : true
                    )
                )
            >

            <span class="text-sm font-medium text-gray-700">
                Faol kategoriya
            </span>
        </label>

        @error('is_active')
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>

    <div class="flex items-center gap-3 border-t pt-5">
        <button
            type="submit"
            class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold
                   text-white shadow-sm hover:bg-indigo-500"
        >
            {{ $isEdit ? 'Yangilash' : 'Saqlash' }}
        </button>

        <a
            href="{{ route('categories.index') }}"
            class="rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold
                   text-gray-700 hover:bg-gray-300"
        >
            Bekor qilish
        </a>
    </div>
</div>
