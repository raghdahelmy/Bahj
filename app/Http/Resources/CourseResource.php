<?php

namespace App\Http\Resources;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray($request)
    {
        $user = null;

        if ($request->bearerToken()) {
            $user = Auth::guard('sanctum')->user();
        }

        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'category_name' => $this->category ? $this->category->name : null,
            'name' => $this->name,
            'course_includes'=>$this->course_includes,
            'price'=>$this->price,
            'description' => $this->description,
            'duration' => $this->duration,
            'level' => $this->level,
            'type' => $this->type,
            'age_type' => $this->age_type,
            'sections' => $this->sections ? SectionResource::collection($this->sections) : [],
            'average_rating' => $this->averageRating(),
            'rate_count' => $this->ratings()->count(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
             'image' => $this->img ? asset('storage/' . $this->img) : null,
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

        ];
    }
}
