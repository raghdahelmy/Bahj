<?php

namespace App\Http\Resources;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request)
    {
        $user = null;

        if ($request->bearerToken()) {
            $user = Auth::guard('sanctum')->user();
        }


        return [

            'id' => $this->id,
            'type_id' => $this->type_id,
            'type_name' => $this->type->name,
            'name' => $this->name,
            'description' => $this->description,
            'product_stock' => $this->quantity,
            'product-price' => $this->price,
            'average_rating' => $this->averageRating(),
            'rate_count' => $this->ratings()->count(),
            'reviews' => $this->ratings->map(function ($rating) {
                return [
                    'id'      => $rating->id,
                    'rate'    => $rating->rate,
                    'comment' => $rating->comment,
                    'user'    => [
                        'id'   => $rating->user->id,
                        'name' => $rating->user->name,
                    ],
                    'created_at' => $rating->created_at?->toDateTimeString(),
                ];
            }),

            'price_afterDiscount' => $this->applyDiscount(),
            'current_offer' => $this->offers()->first()
                ? [
                    'id' => $this->offers()->first()->id,
                    'discount' => $this->offers()->first()->discount,
                    'title' => $this->offers()->first()->title,
                    'status' => $this->offers()->first()->end_date < now() ? 'expired' : 'active',
                ]
                : null,
            'is_favorited' => $user
                ? $this->wishlists->where('user_id', $user->id)->isNotEmpty()
                : false,
            'wishlistID' => $user
                ? $this->wishlists->where('user_id', $user->id)->first()
                : null,



            // ✅ هنا بنرجّع الصورة مع لينك كامل
            'image' => $this->img
                ? collect($this->img)->map(function ($img) {
                    return asset('storage/' . $img);
                })->toArray()
                : [],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at?->toDateTimeString(),


        ];
    }
}
