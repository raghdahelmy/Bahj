<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Traits\ApiResponseTrait;
use App\Http\Resources\CourseResource;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    use ApiResponseTrait;

    // ============================
    // 🔐 دالة فحص الصلاحية
    // ============================
    private function checkRole()
    {
        $user = Auth::user();

        if (!in_array($user->role, ['admin', 'trainer'])) {
            return $this->errorResponse(
                null,
                'غير مسموح لك بتنفيذ هذا الإجراء',
                403
            );
        }

        return null;
    }

    // عرض كل الكورسات
    public function index()
    {
        $courses = Course::with('category')->latest()->get();

        return $this->successResponse(
            CourseResource::collection($courses),
            'تم جلب الكورسات بنجاح'
        );
    }

    // عرض كورس واحد
    public function show($id)
    {
        $course = Course::with('sections')->findOrFail($id);

        return $this->successResponse(
            new CourseResource($course),
            'تم جلب الكورس بنجاح'
        );
    }

    // إنشاء كورس جديد
    public function store(StoreCourseRequest $request)
    {
        if ($response = $this->checkRole()) return $response;

        $data = $request->validated();
        if ($request->hasFile('img')) {
            $path = $request->file('img')->store('courses', 'public');
            $data['img'] = $path;
        }


        $course = Course::create($data);

        return $this->successResponse(
            new CourseResource($course),
            'تم إنشاء الكورس بنجاح',
            201
        );
    }

    // تحديث كورس
    public function update(UpdateCourseRequest $request, $id)
    {
        if ($response = $this->checkRole()) return $response;

        $course = Course::findOrFail($id);
        $data = $request->validated();

         if ($request->hasFile('img')) {
            $path = $request->file('img')->store('courses', 'public');
            $data['img'] = $path;
        }

        $course->update($data);

        return $this->successResponse(
            new CourseResource($course),
            'تم تحديث الكورس بنجاح'
        );
    }

    // حذف كورس
    public function destroy($id)
    {
        if ($response = $this->checkRole()) return $response;

        $course = Course::findOrFail($id);
        $course->delete();

        return $this->successResponse(
            null,
            'تم حذف الكورس بنجاح'
        );
    }

    public function related(Course $course)
{
    $related = Course::where('id', '!=', $course->id)
        ->where(function ($q) use ($course) {
            $q->where('category_id', $course->category_id)
                ->orWhere('age_type', $course->age_type)
                ->orWhere('level', $course->level);
        })
        ->orderByRaw('ABS(price - ?) ASC', [$course->price])
        ->take(4)
        ->get();

    return $this->successResponse(
    CourseResource::collection($related),
        'تم عرض المشابهه بنجاح',
        200
    );
}

}
