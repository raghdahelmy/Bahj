<?php

namespace App\Http\Requests\Section;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSectionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'sometimes|string|max:255',
            'course_id' => 'sometimes|exists:courses,id',
        ];
    }

    public function messages()
    {
        return [
            'name.string' => 'اسم السيكشن يجب أن يكون نصًا',
            'name.max'    => 'اسم السيكشن لا يجب أن يزيد عن 255 حرفًا',

            'course_id.exists' => 'الكورس المحدد غير موجود',
        ];
    }
}
