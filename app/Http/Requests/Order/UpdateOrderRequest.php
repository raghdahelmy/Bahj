<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        // السماح فقط لصاحب الطلب بتحديثه
        $order = $this->route('order');
        return auth()->check() && $order && $order->user_id === auth()->id();
    }

    public function rules(): array
    {
        return [
            // حالة الطلب
            'status' => 'sometimes|string|in:pending,processing,completed,cancelled',

            // المنتجات
            'items' => 'sometimes|array|min:1',
            'items.*.product_id' => 'required_with:items|exists:products,id',
            'items.*.quantity' => 'required_with:items|integer|min:1',

            // بيانات الشحن
            'shipping_name' => 'sometimes|string',
            'shipping_phone' => 'sometimes|string',
            'shipping_address' => 'sometimes|string',
            'shipping_city' => 'sometimes|string',
        ];
    }

    public function messages(): array
    {
        return [
            // حالة الطلب
            'status.in' => 'حالة الطلب غير صحيحة.',

            // المنتجات
            'items.array' => 'يجب أن تكون المنتجات في شكل مصفوفة.',
            'items.min' => 'يجب أن يحتوي الطلب على منتج واحد على الأقل.',
            'items.*.product_id.required_with' => 'يجب تحديد المنتج عند تعديل العناصر.',
            'items.*.product_id.exists' => 'المنتج المختار غير موجود.',
            'items.*.quantity.required_with' => 'يجب تحديد الكمية عند تعديل العناصر.',
            'items.*.quantity.integer' => 'يجب أن تكون الكمية رقمًا صحيحًا.',
            'items.*.quantity.min' => 'أقل كمية هي 1.',

            // بيانات الشحن
            'shipping_name.string' => 'اسم المستلم يجب أن يكون نصًا صحيحًا.',
            'shipping_phone.string' => 'رقم الهاتف يجب أن يكون نصًا صحيحًا.',
            'shipping_address.string' => 'عنوان الشحن يجب أن يكون نصًا صحيحًا.',
            'shipping_city.string' => 'مدينة الشحن يجب أن تكون نصًا صحيحًا.',
        ];
    }
}
