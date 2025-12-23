<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OfferResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'discount'    => $this->discount,
            'status'      => $this->status ?? 'active',

            'image_url'   => $this->image
                ? asset('storage/' . $this->image)
                : null,

            'start_date'  => optional($this->start_date)->format('Y-m-d H:i:s'),
            'end_date'    => optional($this->end_date)->format('Y-m-d H:i:s'),


            'offerable_type' => class_basename($this->offerable_type),
            // هنا نرجّع الـ Resource المناسب حسب النوع
            'offerable' => $this->whenLoaded('offerable', function () {

                $model = $this->offerable;

                switch (class_basename($this->offerable_type)) {

                    case 'Product':
                        return new ProductResource($model);
                    case 'Course':
                        return new CourseResource($model);
                    case 'Meetup':
                        return new MeetupResource($model);

                    default:
                        return [
                            'id' => $model->id ?? null,
                            'name' => $model->name ?? $model->title ?? null,
                        ];
                }
            }),
        ];
    }
}
