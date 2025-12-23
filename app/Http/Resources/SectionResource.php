<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\LessonResource;

class SectionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'course_id' => $this->course_id,
            'lessons' => LessonResource::collection($this->lessons),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
