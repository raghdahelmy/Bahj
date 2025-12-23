<?php

namespace App\Http\Controllers;

use App\Models\Vision;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class VisionController extends Controller
{
    use ApiResponseTrait;

    public function show()
    {
        $vision = Vision::first();

        $visionData = [
            'title' => $vision->title,
            'description' => $vision->description,
            'image' => $vision->image_url,
            'created_at' => $vision->created_at,
            'updated_at' => $vision->updated_at,
        ];

        return $this->successResponse($visionData, 'تم العرض بنجاح', 200);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('visions', 'public');
        }

        $vision = Vision::first();

        if (!$vision) {
            $vision = Vision::create($validated);
            $message = "تم الانشاء بنجاح";
            $status = 201;
        } else {
            $vision->update($validated);
            $message = "تم التعديل بنجاح";
            $status = 200;
        }

        $visionData = [
            'title' => $vision->title,
            'description' => $vision->description,
            'image' => $vision->image_url,
            'created_at' => $vision->created_at,
            'updated_at' => $vision->updated_at,
        ];

        return $this->successResponse($visionData, $message, $status);
    }
}
