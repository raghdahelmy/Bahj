<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'total_price' => $this->total_price,
            'created_at' => $this->created_at->format('Y-m-d H:i'),
            'status' => $this->status,
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
                'role' => $this->user->role,
            ],
              'shipping' => [
        'name' => $this->shipping_name,
        'phone' => $this->shipping_phone,
        'address' => $this->shipping_address,
        'city' => $this->shipping_city,
    ],

            'items' => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
