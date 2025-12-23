<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'name'            => $this->name,
            'email'           => $this->email,
            'phone'           => $this->phone,
            'role'            => $this->role,
            'approval_status' => $this->approval_status, // pending | approved | rejected

            // ✅ صور وملفات (لو موجودة)
            'image' => $this->avatar
                ? asset('storage/' . $this->avatar)
                : null,

            'id_image' => $this->id_image
                ? asset('storage/' . $this->id_image)
                : null,

            'license_file' => $this->license_file
                ? asset('storage/' . $this->license_file)
                : null,

            'additional_file' => $this->additional_file
                ? asset('storage/' . $this->additional_file)
                : null,

            // ✅ وقت الإنشاء والتحديث
            'created_at' => $this->created_at
                ? $this->created_at->format('Y-m-d H:i:s')
                : null,

            'updated_at' => $this->updated_at
                ? $this->updated_at->format('Y-m-d H:i:s')
                : null,
        ];
    }
}
