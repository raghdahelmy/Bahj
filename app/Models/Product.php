<?php

namespace App\Models;

use App\Models\Category;
use App\Traits\HasOffers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory,HasOffers;

    protected $fillable = [
        'type_id',
        'name',
        'img',
        'price',
        'description',
         'user_id',
         'quantity',
    ];


  protected $casts = [
    'price' => 'float',
    'discount_amount' => 'float',
    'discount_percentage' => 'float',
    'img' => 'array',
];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // علاقة المنتج بالقسم
    public function type()
    {
        return $this->belongsTo(Type::class);
    }


    public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}


    public function orders()
{
    return $this->belongsToMany(Order::class, 'order_items')
                ->withPivot(['quantity', 'price', 'total'])
                ->withTimestamps();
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


public function decreaseStock($quantity)
{
    if ($this->quantity >= $quantity) {
        $this->quantity -= $quantity;
    } else {
        $this->quantity = 0;
    }

    $this->save();
}



}
