<?php

namespace App\Http\Requests\Offer;

use Illuminate\Foundation\Http\FormRequest;

class StoreOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        // السماح فقط للأدمن
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date|after_or_equal:today',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'offerable_id' => 'required|integer',
            'offerable_type' => 'required|in:product,meetup,lesson,course',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // ✅ الصورة اختيارية
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => __('offer.title_required'),
            'title.string' => __('offer.title_string'),
            'title.max' => __('offer.title_max'),
            'discount.numeric' => __('offer.discount_numeric'),
            'discount.min' => __('offer.discount_min'),
            'start_date.after_or_equal' => 'تاريخ بداية العرض لا يمكن أن يكون قبل اليوم.',
            'end_date.after_or_equal' => 'تاريخ نهاية العرض لا يمكن أن يكون قبل تاريخ البداية.',
            'offerable_id.required' => __('offer.offerable_id_required'),
            'offerable_type.required' => __('offer.offerable_type_required'),
            'offerable_type.in' => __('offer.invalid_type'),
            'image.image' => 'يجب أن تكون الصورة من نوع صورة.',
            'image.mimes' => 'يُسمح فقط بصيغ jpeg, png, jpg, webp.',
            'image.max' => 'الحد الأقصى لحجم الصورة هو 2 ميجابايت.',
        ];
    }
}
