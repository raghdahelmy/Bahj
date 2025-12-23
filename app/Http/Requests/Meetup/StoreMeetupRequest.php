<?php

namespace App\Http\Requests\Meetup;

use Illuminate\Foundation\Http\FormRequest;

class StoreMeetupRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

   public function rules()
{
    return [

        // البيانات الأساسية
        'name'        => 'required|string|max:255',
        'description' => 'required|string',
        'features'    => 'nullable|array',
        'image'       => 'nullable|image',

        // تفاصيل الفعالية
        'start_date'  => 'required|date',
        'end_date'    => 'nullable|date|after_or_equal:start_date',
        'start_time'  => 'required',
        'end_time'    => 'required',
        'location'    => 'required|string',

        'duration_hours' => 'nullable|integer|min:1',
        'capacity'       => 'nullable|integer|min:1',

        'age_type' => 'nullable|in:3-6,7-10,11-14,+15',
        'type'     => 'nullable|in:صيف بهج,خريف بهج,صقيع بهج,يوم المرح,سائر بهج,فتيات بهج',

        // التذاكر
        'ticket_type'    => 'required|string',
        'price'          => 'nullable|numeric|min:0',
        'total_tickets'  => 'required|integer|min:1',
        'booked_tickets' => 'nullable|integer|min:0|lte:total_tickets',

        // الإعدادات
        'show_remaining_seats' => 'boolean',
        'allow_cancellation'   => 'boolean',
        'cancellation_policy'  => 'nullable|string',

        // الحالة
        'status' => 'in:draft,published',
    ];
}
public function messages()
{
    return [

        // الاسم والوصف
        'name.required' => 'اسم الفعالية مطلوب',
        'description.required' => 'وصف الفعالية مطلوب',

        // التواريخ
        'start_date.required' => 'تاريخ البداية مطلوب',
        'start_date.date' => 'تاريخ البداية غير صحيح',
        'end_date.after_or_equal' => 'تاريخ النهاية يجب أن يكون بعد تاريخ البداية',

        // الوقت
        'start_time.required' => 'وقت البداية مطلوب',
        'end_time.required' => 'وقت النهاية مطلوب',

        // المكان
        'location.required' => 'المكان مطلوب',

        // الفئة العمرية
        'age_type.in' => 'الفئة العمرية يجب أن تكون: 3-6 ، 7-10 ، 11-14 أو +15',

        // النوع
        'type.in' => 'نوع الفعالية غير صحيح',

        // التذاكر
        'ticket_type.required' => 'نوع التذكرة مطلوب',
        'total_tickets.required' => 'عدد التذاكر مطلوب',
        'total_tickets.min' => 'عدد التذاكر يجب ألا يقل عن 1',

        'booked_tickets.lte' => 'عدد التذاكر المحجوزة لا يمكن أن يتجاوز الإجمالي',

        // السعر
        'price.numeric' => 'السعر يجب أن يكون رقمًا صحيحًا',

        // الإعدادات
        'show_remaining_seats.boolean' => 'قيمة إظهار المقاعد غير صحيحة',
        'allow_cancellation.boolean' => 'قيمة السماح بالإلغاء غير صحيحة',

        // الحالة
        'status.in' => 'الحالة يجب أن تكون draft أو published',
    ];
}

}
