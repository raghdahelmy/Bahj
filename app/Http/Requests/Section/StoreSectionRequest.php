<?php

namespace App\Http\Requests\Section;

use Illuminate\Foundation\Http\FormRequest;

class StoreSectionRequest extends FormRequest
{
    public function authorize()
    {
        return true; // لو عايزة تحميه بالسياسة ممكن تعدلي هنا
    }

   public function rules()
{
    return [
        'name' => 'required|string|max:255',
        'course_id' => 'required|exists:courses,id',
    ];
}

public function messages()
{
    return [
        'name.required' => 'اسم السيكشن مطلوب',
        'name.string'   => 'اسم السيكشن يجب أن يكون نصًا',
        'name.max'      => 'اسم السيكشن لا يجب أن يزيد عن 255 حرفًا',

        'course_id.required' => 'يجب تحديد الكورس التابع له هذا السيكشن',
        'course_id.exists'   => 'الكورس المحدد غير موجود',
    ];
}

}
