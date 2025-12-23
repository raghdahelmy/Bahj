<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,

            // بيانات صاحب الحجز
            'beneficiary_name' => $this->beneficiary_name,
            'age' => $this->age,
            'national_id' => $this->national_id,

            'health' => [
                'has_disease' => (bool) $this->has_disease,
                'needs_companion' => (bool) $this->needs_companion,
            ],

            // التواصل
            'phone' => $this->phone,
            'address' => $this->address,

            // معلومات إضافية
            'source' => $this->source,
            'notes' => $this->notes,

            // حالة الحجز
            'booking-status' => $this->status,

            // الفعالية المرتبطة
            'meetup' => [
                'id' => $this->meetup?->id,
                'name' => $this->meetup?->name,
                'date' => $this->meetup?->start_date,
                'location' => $this->meetup?->location,
            ],

            // بيانات صاحب الحساب (لو احتاجتيها للأدمن)
            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                ];
            }),

            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
