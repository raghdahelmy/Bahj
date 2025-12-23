<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
        'price',
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

   public function getDiscountedPriceAttribute()
{
    // لو فيه عرض نشط على المنتج
    $discountedPrice = $this->product->applyDiscount();

    // لو مفيش خصم نشط، نرجع السعر الأصلي
    return $discountedPrice ?? $this->product->price;
}

// تحديث subtotal ليستخدم السعر بعد الخصم
public function getSubtotalAttribute()
{
    return $this->discounted_price * $this->quantity;
}

}
