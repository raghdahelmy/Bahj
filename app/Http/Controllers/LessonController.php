<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Http\Requests\Lesson\StoreLessonRequest;
use App\Http\Requests\Lesson\UpdateLessonRequest;
use App\Http\Resources\LessonResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    use ApiResponseTrait;

   
    public function index()
    {
        $lessons = Lesson::with(['wishlists', 'offers','ratings.user'])->latest()->get();
        return $this->successResponse(LessonResource::collection($lessons), 'تم جلب الدروس بنجاح');
    }

   
public function show($id)
{
    $lesson = Lesson::with(['wishlists', 'offers', 'ratings.user'])->find($id);

    if (!$lesson) {
        return $this->errorResponse('الدرس غير موجود', 404);
    }

    return $this->successResponse(
        new LessonResource($lesson),
        'تم جلب الدرس بنجاح'
    );
}



    
    public function store(StoreLessonRequest $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'trainer'])) {
            return $this->errorResponse('غير مصرح لك بإضافة درس', 403);
        }

        $lesson = Lesson::create($request->validated());

        return $this->successResponse(new LessonResource($lesson), 'تم إنشاء الدرس بنجاح', 201);
    }

    
    public function update(UpdateLessonRequest $request, $id)
    {
        if (!in_array(Auth::user()->role, ['admin', 'trainer'])) {
            return $this->errorResponse('غير مصرح لك بتحديث درس', 403);
        }

        $lesson = Lesson::findOrFail($id);
        $lesson->update($request->validated());

        return $this->successResponse(new LessonResource($lesson), 'تم تحديث الدرس بنجاح');
    }

   
    public function destroy($id)
    {
        if (!in_array(Auth::user()->role, ['admin', 'trainer'])) {
            return $this->errorResponse('غير مصرح لك بحذف درس', 403);
        }

        $lesson = Lesson::findOrFail($id);
        $lesson->delete();

        return $this->successResponse(null, 'تم حذف الدرس بنجاح');
    }
}
