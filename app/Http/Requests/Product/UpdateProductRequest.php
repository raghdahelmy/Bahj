<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type_id' => 'sometimes|exists:types,id',
            'name' => 'sometimes|string|max:255',
            'img' => 'sometimes|array',
            'img.*' => 'image|mimes:jpg,jpeg,png|max:2048',
            'price' => 'sometimes|numeric',
            'description' => 'nullable|string',
            'quantity'    => 'sometimes|integer|min:1', // ✅ تحديث الكمية ممكن جزئي

        ];
    }

    public function messages(): array
    {
        return [
            'type_id.exists' => 'القسم المحدد غير موجود.',
            'name.required' => 'حقل اسم المنتج مطلوب.',
            'price.required' => 'حقل السعر مطلوب.',
            'quantity.integer'     => 'الكمية يجب أن تكون عددًا صحيحًا.',
            'quantity.min'         => 'يجب ألا تقل الكمية عن 1.',
             'img.array' => 'الصور يجب أن تكون مصفوفة.',
            'img.*.image' => 'كل ملف من الصور يجب أن يكون صورة صالحة.',
            'img.*.mimes' => 'كل صورة يجب أن تكون من نوع: jpg, jpeg, png.',
            'img.*.max' => 'حجم كل صورة لا يمكن أن يزيد عن 2 ميجابايت.',
        ];
    }
}
