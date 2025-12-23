<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone' => 'nullable|string|max:20|unique:users,phone,' . $this->user()->id,
            'address' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|max:2048',
            'bio' => 'nullable|string',
            'name' => 'nullable|string'
        ];
    }

    public function messages(): array
    {
        return [
            'phone.string' => 'رقم الهاتف يجب أن يكون نصًا',
            'phone.max' => 'رقم الهاتف طويل جدًا',
            'phone.unique' => 'رقم الهاتف مستخدم من قبل',
            'address.string' => 'العنوان يجب أن يكون نصًا',
            'address.max' => 'العنوان طويل جدًا',
            'avatar.image' => 'الصورة يجب أن تكون ملف صورة',
            'avatar.max' => 'حجم الصورة كبير جدًا',
            'bio.string' => 'النبذة يجب أن تكون نصًا',
            'name.string' => 'الاسم يجب أن تكون نصًا',
        ];
    }
}
