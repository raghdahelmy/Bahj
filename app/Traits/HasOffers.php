<?php

namespace App\Traits;

use App\Models\Offer;

trait HasOffers
{
    public function applyDiscount()
    {
        // نجيب أول عرض ساري
        $offer = $this->offers()
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        if (!$offer) {
            return $this->price; // مفيش عرض
        }

        // احسبي السعر بعد الخصم
        $discount = $offer->discount;
        $finalPrice = $this->price - ($this->price * ($discount / 100));

        return round($finalPrice, 2);
    }
}
