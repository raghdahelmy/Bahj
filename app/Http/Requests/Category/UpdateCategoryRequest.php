<?php

namespace App\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
{
    return [
        'name'  => 'sometimes|string|max:255',
        'image' => 'sometimes|image|mimes:jpeg,png,jpg,webp|max:2048',
    ];
}


    public function messages(): array
    {
        return [
            'name.required' => 'اسم القسم مطلوب.',
            'name.string'   => 'اسم القسم يجب أن يكون نصاً.',
            'name.max'      => 'اسم القسم يجب ألا يتجاوز 255 حرفاً.',
            
            // image
            'image.image'   => 'الملف المرفوع يجب أن يكون صورة.',
            'image.mimes'   => 'الصورة يجب أن تكون بإحدى الصيغ التالية: jpeg, jpg, png, webp.',
            'image.max'     => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت.',
        ];
    }
}
