<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'duration',
        'level',
        'type',
        'age_type',
        'price',
        'course_includes',
        'img',
    ];


    protected $casts = [
    'course_includes' => 'array',
];

    // علاقة الكورس بالقسم
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // علاقة الكورس بالسيكشنات
    public function sections()
    {
        return $this->hasMany(Section::class);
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
