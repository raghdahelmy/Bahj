<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'subscription_id',
        'trip_subscription_id',
        'rental_booking_id',
        'order_id',
        'gateway',
        'payment_id',
        'status',
        'amount',
        'currency',
        'meta',
        'notes',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    // 🔹 علاقة مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔹 علاقة مع اشتراك الدرس
    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    // 🔹 علاقة مع حجز الرحلة
    public function tripSubscription()
    {
        return $this->belongsTo(TripSubscription::class);
    }

    // 🔹 علاقة مع حجز الإيجار
    public function rentalBooking()
    {
        return $this->belongsTo(RentalBooking::class);
    }

    // 🔹 علاقة مع الطلب
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function payoutItem()
{
    return $this->hasOne(PayoutRequestItem::class, 'payment_id');
}

}
