<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rating;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:lesson,meetup,product',
            'id' => 'required|integer',
            'rate' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $user = auth()->user();

        // حددي نوع الموديل
        $modelClass = match ($request->type) {
            'lesson' => \App\Models\Lesson::class,
            'product' => \App\Models\Product::class,
            'meetup'=>\App\Models\Meetup::class,
        };

        $model = $modelClass::findOrFail($request->id);

        // يمنع المستخدم من تقييم نفس العنصر أكثر من مرة
        Rating::updateOrCreate(
            [
                'user_id' => $user->id,
                'rateable_id' => $model->id,
                'rateable_type' => $modelClass,
            ],
            [
                'rate' => $request->rate,
                'comment' => $request->comment,
            ]
        );

        return response()->json([
            'message' => 'تم حفظ التقييم بنجاح',
            'average_rating' => $model->averageRating()
        ]);
    }
}
