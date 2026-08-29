<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Product $product */
        $product = $this->route('product');

        $primaryBarcodeId = $product
            ->barcodes()
            ->where('is_primary', true)
            ->value('id');

        return [
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'unit_id' => [
                'required',
                'integer',
                'exists:units,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:100',

                Rule::unique('products', 'code')
                    ->ignore($product->id),
            ],

            'barcode' => [
                'nullable',
                'string',
                'max:100',

                Rule::unique('product_barcodes', 'barcode')
                    ->ignore($primaryBarcodeId),
            ],

            'description' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'minimum_quantity' => [
                'required',
                'integer',
                'min:0',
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
            'category_id.required' => 'Kategoriyani tanlang.',
            'category_id.integer' => 'Kategoriya noto‘g‘ri tanlangan.',
            'category_id.exists' => 'Tanlangan kategoriya mavjud emas.',

            'unit_id.required' => 'O‘lchov birligini tanlang.',
            'unit_id.integer' => 'O‘lchov birligi noto‘g‘ri tanlangan.',
            'unit_id.exists' => 'Tanlangan o‘lchov birligi mavjud emas.',

            'name.required' => 'Mahsulot nomini kiriting.',
            'name.string' => 'Mahsulot nomi matn bo‘lishi kerak.',
            'name.max' => 'Mahsulot nomi 255 belgidan oshmasligi kerak.',

            'code.required' => 'Mahsulot kodini kiriting.',
            'code.string' => 'Mahsulot kodi matn bo‘lishi kerak.',
            'code.max' => 'Mahsulot kodi 100 belgidan oshmasligi kerak.',
            'code.unique' => 'Bunday kodli mahsulot mavjud.',

            'barcode.string' => 'Shtrix-kod noto‘g‘ri formatda.',
            'barcode.max' => 'Shtrix-kod 100 belgidan oshmasligi kerak.',
            'barcode.unique' => 'Bu shtrix-kod boshqa mahsulotga biriktirilgan.',

            'description.string' => 'Izoh matn bo‘lishi kerak.',
            'description.max' => 'Izoh 3000 belgidan oshmasligi kerak.',

            'minimum_quantity.required' => 'Minimal qoldiqni kiriting.',
            'minimum_quantity.integer' => 'Minimal qoldiq butun son bo‘lishi kerak.',
            'minimum_quantity.min' => 'Minimal qoldiq manfiy bo‘lishi mumkin emas.',

            'is_active.boolean' => 'Mahsulot holati noto‘g‘ri.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),

            'code' => strtoupper(
                trim((string) $this->input('code'))
            ),

            'barcode' => $this->filled('barcode')
                ? trim((string) $this->input('barcode'))
                : null,

            'description' => $this->filled('description')
                ? trim((string) $this->input('description'))
                : null,

            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
