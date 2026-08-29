<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',

                Rule::unique('categories', 'name')
                    ->ignore($this->route('category')),
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Kategoriya nomini kiriting.',
            'name.string' => 'Kategoriya nomi matn bo‘lishi kerak.',
            'name.max' => 'Kategoriya nomi 255 ta belgidan oshmasligi kerak.',
            'name.unique' => 'Bunday nomdagi kategoriya mavjud.',

            'description.string' => 'Izoh matn ko‘rinishida bo‘lishi kerak.',
            'description.max' => 'Izoh 2000 ta belgidan oshmasligi kerak.',

            'is_active.boolean' => 'Kategoriya holati noto‘g‘ri.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'description' => $this->filled('description')
                ? trim((string) $this->input('description'))
                : null,
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
