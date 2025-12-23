<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'category_id' => 'sometimes|exists:categories,id',
            'name' => 'sometimes|string|max:255',

          'img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',


            'description' => 'sometimes|string|nullable',
            'duration' => 'sometimes|integer|nullable',

            'price' => 'sometimes|numeric|nullable',
            'book_includes' => 'sometimes|array|nullable',

            'level' => 'sometimes|in:beginner,intermediate,advanced|nullable',
            'type' => 'sometimes|in:online,offline|nullable',
            'age_type' => 'sometimes|in:3-6,7-10,11-14,+15|nullable',
        ];
    }
}
