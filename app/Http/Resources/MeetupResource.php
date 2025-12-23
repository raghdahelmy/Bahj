<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MeetupResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,

            'name'        => $this->name,
            'description' => $this->description,
            'features'    => $this->features,
            'age_type'    => $this->age_type,
            'type' => $this->type,
            'image'       => $this->image ? asset('storage/' . $this->image) : null,
            'price_afterDiscount' => $this->applyDiscount(),
            'current_offer' => $this->offers()->first()
                ? [
                    'id' => $this->offers()->first()->id,
                    'discount' => $this->offers()->first()->discount,
                    'title' => $this->offers()->first()->title,
                    'status' => $this->offers()->first()->end_date < now() ? 'expired' : 'active',
                ]
                : null,
            'date' => [
                'start' => $this->start_date,
                'end'   => $this->end_date,
            ],
            'time' => [
                'start' => $this->start_time,
                'end'   => $this->end_time,
            ],
            'location' => $this->location,
            'duration_hours' => $this->duration_hours,

            'ticket' => [
                'type'           => $this->ticket_type,
                'price'          => $this->price,
                'total_tickets'  => $this->total_tickets,
                'booked_tickets' => $this->booked_tickets,
                'capacity'       => $this->capacity,
            ],

            'settings' => [
                'allow_cancellation'  => (bool) $this->allow_cancellation,
                'cancellation_policy' => $this->cancellation_policy,
                'remaining_seats'     => $this->show_remaining_seats
                    ? $this->remaining_seats
                    : null,
            ],

            'status' => $this->status,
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
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
