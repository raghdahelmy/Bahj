<?php

namespace App\Http\Requests\Meetup;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMeetupRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [

            // البيانات الأساسية
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'features' => 'nullable|array',
            'image' => 'nullable|image',

            // تفاصيل الفعالية
            'start_date' => 'sometimes|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',

            'start_time' => 'sometimes',
            'end_time' => 'sometimes',

            'location' => 'sometimes|string',
            'duration_hours' => 'nullable|integer|min:1',
            'capacity' => 'nullable|integer|min:1',

            'age_type' => 'nullable|in:3-6,7-10,11-14,+15',
            'type' => 'nullable|in:صيف بهج,خريف بهج,صقيع بهج,يوم المرح,سائر بهج,فتيات بهج',

            // التذاكر
            'ticket_type' => 'sometimes|string',
            'price' => 'nullable|numeric|min:0',

            'total_tickets' => 'sometimes|integer|min:1',
            'booked_tickets' => 'nullable|integer|min:0|lte:total_tickets',

            // الإعدادات
            'show_remaining_seats' => 'boolean',
            'allow_cancellation' => 'boolean',
            'cancellation_policy' => 'nullable|string',

            // الحالة
            'status' => 'in:draft,published'
        ];
    }

    public function messages()
    {
        return [

            // الاسم
            'name.string' => 'اسم الفعالية يجب أن يكون نصًا',
            'name.max' => 'اسم الفعالية طويل جدًا',

            // الصورة
            'image.image' => 'الملف المرفوع يجب أن يكون صورة',

            // التواريخ
            'start_date.date' => 'تاريخ البداية غير صحيح',
            'end_date.date' => 'تاريخ النهاية غير صحيح',
            'end_date.after_or_equal' => 'تاريخ النهاية يجب أن يكون بعد أو مساوي لتاريخ البداية',

            // المكان
            'location.string' => 'المكان يجب أن يكون نصًا',

            // المدة
            'duration_hours.integer' => 'مدة الفعالية يجب أن تكون رقمًا صحيحًا',
            'duration_hours.min' => 'مدة الفعالية يجب أن تكون ساعة واحدة على الأقل',

            // السعة
            'capacity.integer' => 'السعة يجب أن تكون رقمًا',
            'capacity.min' => 'السعة يجب أن تكون على الأقل مقعد واحد',

            // النوع
            'type.in' => 'نوع الفعالية غير صحيح',

            // العمر
            'age_type.in' => 'الفئة العمرية يجب أن تكون: 3-6 أو 7-10 أو 11-14 أو +15',

            // التذاكر
            'ticket_type.string' => 'نوع التذكرة يجب أن يكون نصًا',
            'price.numeric' => 'سعر التذكرة يجب أن يكون رقمًا',
            'total_tickets.integer' => 'عدد التذاكر يجب أن يكون رقمًا صحيحًا',
            'total_tickets.min' => 'عدد التذاكر يجب ألا يقل عن 1',

            'booked_tickets.integer' => 'عدد التذاكر المحجوزة يجب أن يكون رقمًا',
            'booked_tickets.lte' => 'عدد التذاكر المحجوزة لا يمكن أن يتجاوز العدد الكلي',

            // الإعدادات
            'show_remaining_seats.boolean' => 'إظهار المقاعد يجب أن يكون true أو false',
            'allow_cancellation.boolean' => 'السماح بالإلغاء يجب أن يكون true أو false',

            // السياسة
            'cancellation_policy.string' => 'سياسة الإلغاء يجب أن تكون نصًا',

            // الحالة
            'status.in' => 'الحالة يجب أن تكون draft أو published',
        ];
    }
}
