<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check(); // لازم يكون داخل الحساب
    }

    public function rules(): array
    {
        return [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'يجب إدخال كلمة المرور الحالية.',
            'new_password.required' => 'يجب إدخال كلمة المرور الجديدة.',
            'new_password.confirmed' => 'تأكيد كلمة المرور الجديدة غير متطابق.',
            'new_password.min' => 'كلمة المرور الجديدة يجب ألا تقل عن 8 أحرف.',
        ];
    }
}
