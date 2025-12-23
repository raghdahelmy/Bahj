<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total',
        'shipping',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function calculateTotal()
{
    return $this->items->sum(function ($item) {

        $price = $item->price;

        // إذا فيه عرض نشط للمنتج
        $offer = $item->product->offers()
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        if ($offer) {
            $price -= ($price * $offer->discount / 100); // خصم بالنسبة المئوية
        }

        return $price * $item->quantity;
    });
}

}
