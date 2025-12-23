<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'        => $this->id,
            'user_id'   => $this->user_id,
            'sub_total' => $this->calculateTotal(),
            'shipping'  => $this->shipping,
            'total'     => $this->calculateTotal() + $this->shipping, // الإجمالي + الشحن
            'items'     => CartItemResource::collection($this->items),
            'created_at' => $this->created_at->toDateTimeString(),

        ];
    }
}
