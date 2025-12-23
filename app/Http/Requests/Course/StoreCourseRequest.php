<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
            'duration' => 'nullable|integer',
            'price' => 'required|numeric',
            'course_includes' => 'nullable|array',
            'level' => 'nullable|in:beginner,intermediate,advanced',
            'type' => 'nullable|in:online,offline',
            'age_type' => 'nullable|in:3-6,7-10,11-14,+15',
        ];
    }
}
