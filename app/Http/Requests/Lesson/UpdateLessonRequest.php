<?php

namespace App\Http\Requests\Lesson;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLessonRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'section_id' => 'sometimes|exists:sections,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'video_link' => 'nullable|url',
            'duration' => 'nullable|integer',
        ];
    }
}
