<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meetup extends Model
{
    protected $fillable = [
        'name',
        'description',
        'features',
        'age_type',
        'type',
        'image',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'location',
        'duration_hours',
        'ticket_type',
        'price',
        'total_tickets',
        'booked_tickets',
        'show_remaining_seats',
        'allow_cancellation',
        'cancellation_policy',
        'status',
        'capacity',
    ];

    protected $casts = [
        'features' => 'array',
        'instant_booking' => 'boolean',
        'show_remaining_seats' => 'boolean',
        'allow_cancellation' => 'boolean',
    ];

    // عدد المقاعد المتبقية
    public function getRemainingSeatsAttribute()
    {
        return $this->total_tickets - $this->booked_tickets;
    }

    // هل الفعالية ممتلئة؟
    public function getIsFullAttribute()
    {
        return $this->remaining_seats <= 0;
    }

     public function bookings()
    {
        return $this->hasMany(Booking::class);
    }


        public function wishlists()
{
    return $this->morphMany(Wishlist::class, 'wishable');
}


public function ratings()
{
    return $this->morphMany(Rating::class, 'rateable');
}

public function averageRating()
{
    return round($this->ratings()->avg('rate'), 1);
}


    public function offers()
{
    return $this->morphMany(Offer::class, 'offerable')
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->orderByDesc('discount'); // لو في أكتر من عرض ناخد الأكبر
}

public function applyDiscount()
{
    $offer = $this->offers()->first();

    if ($offer && (float)$offer->discount > 0) {
        $price = (float)$this->price;
        return round($price - ($price * (float)$offer->discount / 100), 2);
    }

    // لو مفيش عرض نشط، نرجع null بدل السعر بعد الخصم
    return null;
}

}

