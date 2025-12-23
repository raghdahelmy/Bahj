<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        // السماح فقط للمستخدمين المسجلين بإنشاء طلب
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',

            'shipping_name' => 'required|string',
            'shipping_phone' => 'required|string',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            // المنتجات
            'items.required' => 'يجب تحديد المنتجات المطلوبة.',
            'items.min' => 'يجب أن يحتوي الطلب على منتج واحد على الأقل.',
            
            'items.*.product_id.required' => 'يجب اختيار المنتج.',
            'items.*.product_id.exists' => 'المنتج المختار غير موجود.',
            
            'items.*.quantity.required' => 'يجب تحديد الكمية المطلوبة.',
            'items.*.quantity.integer' => 'يجب أن تكون الكمية رقمًا صحيحًا.',
            'items.*.quantity.min' => 'أقل كمية مسموح بها هي 1.',

            // بيانات الشحن
            'shipping_name.required' => 'يجب إدخال اسم مستلم الشحنة.',
            'shipping_name.string' => 'اسم المستلم يجب أن يكون نصًا صحيحًا.',

            'shipping_phone.required' => 'يجب إدخال رقم هاتف مستلم الشحنة.',
            'shipping_phone.string' => 'رقم الهاتف يجب أن يكون نصًا صحيحًا.',

            'shipping_address.required' => 'يجب إدخال عنوان الشحن.',
            'shipping_address.string' => 'عنوان الشحن يجب أن يكون نصًا صحيحًا.',

            'shipping_city.required' => 'يجب إدخال مدينة الشحن.',
            'shipping_city.string' => 'مدينة الشحن يجب أن تكون نصًا صحيحًا.',
        ];
    }
}
