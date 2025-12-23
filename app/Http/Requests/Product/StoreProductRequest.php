<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // أو تحطي logic حسب المستخدم
    }

    public function rules(): array
    {
        return [
            'type_id' => 'required|exists:types,id',
            'name' => 'required|string|max:255',
            'img' => 'nullable|array',
            'img.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'quantity'    => 'required|integer|min:1', // ✅ تأكيد وجود كمية صحيحة

        ];
    }

    public function messages(): array
    {
        return [
            'type_id.required' => 'حقل القسم مطلوب.',
            'type_id.exists' => 'القسم المحدد غير موجود.',
            'name.required' => 'حقل اسم المنتج مطلوب.',
            'price.required' => 'حقل السعر مطلوب.',
            'quantity.required'    => 'الكمية مطلوبة.',
            'quantity.integer'     => 'الكمية يجب أن تكون عددًا صحيحًا.',
            'quantity.min'         => 'يجب ألا تقل الكمية عن 1.',
            'img.array' => 'الصور يجب أن تكون مصفوفة.',
            'img.*.image' => 'كل ملف من الصور يجب أن يكون صورة صالحة.',
            'img.*.mimes' => 'كل صورة يجب أن تكون من نوع: jpeg, jpg, png.',
            'img.*.max' => 'حجم كل صورة لا يمكن أن يزيد عن 2 ميجابايت.',

        ];
    }
}
