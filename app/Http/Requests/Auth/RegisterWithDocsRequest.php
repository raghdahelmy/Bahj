<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterWithDocsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email',
            'password'         => 'required|min:6|confirmed',
            'role'             => 'required|in:trainer', // المستخدم يختار رول مختلف عن user
            'id_number'        => 'required|string|max:20',
            'id_image'         => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'license_file'     => 'required|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'additional_file'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'            => 'الاسم مطلوب.',
            'email.required'           => 'البريد الإلكتروني مطلوب.',
            'email.unique'             => 'هذا البريد مستخدم من قبل.',
            'password.required'        => 'كلمة المرور مطلوبة.',
            'password.confirmed'       => 'تأكيد كلمة المرور غير متطابق.',
            'role.required'            => 'يجب اختيار نوع الحساب.',
            'role.in'                  => 'نوع الحساب غير صالح.',
            'id_number.required'       => 'رقم الهوية مطلوب.',
            'id_image.required'        => 'صورة الهوية مطلوبة.',
            'license_file.required'    => 'ملف الرخصة مطلوب.',
            'license_file.mimes'       => 'ملف الرخصة يجب أن يكون بصيغة PDF أو صورة.',
            'additional_file.mimes'    => 'الملف الإضافي يجب أن يكون بصيغة PDF أو صورة.',
        ];
    }
}
