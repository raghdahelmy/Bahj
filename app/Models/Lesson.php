<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_id',
        'name',
        'description',
        'video_link',
        'duration',
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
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
