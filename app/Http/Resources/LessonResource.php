<?php

namespace App\Http\Resources;

use App\Http\Resources\SectionResource;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'section_id' => $this->section_id,
        'course_id' => $this->section ? $this->section->course_id : null,
            'name' => $this->name,
            'description' => $this->description,
            'video_link' => $this->video_link,
            'duration' => $this->duration,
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
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
