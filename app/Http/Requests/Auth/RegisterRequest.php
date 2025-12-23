<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'phone' => 'nullable|string|max:15|unique:users,phone',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'الاسم مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.unique' => 'هذا البريد مستخدم من قبل.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
            'phone.unique' => 'رقم الهاتف مستخدم من قبل.',

        ];
    }
}
