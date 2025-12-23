<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\SectionResource;
use App\Http\Requests\Section\StoreSectionRequest;
use App\Http\Requests\Section\UpdateSectionRequest;

class SectionController extends Controller
{
    use ApiResponseTrait;

    public function index()
    {
        $sections = Section::with('lessons')->latest()->get();
        return $this->successResponse(SectionResource::collection($sections));
    }

    public function show($id)
    {
        $section = Section::with('lessons')->findOrFail($id);
        return $this->successResponse(new SectionResource($section));
    }

    public function store(StoreSectionRequest $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'trainer'])) {
            return $this->errorResponse('غير مصرح لك بإضافة درس', 403);
        }

        $section = Section::create($request->validated());
        return $this->successResponse(new SectionResource($section), 'تم إنشاء السيكشن بنجاح', 201);
    }

    public function update(UpdateSectionRequest $request, $id)
    {

        if (!in_array(Auth::user()->role, ['admin', 'trainer'])) {
            return $this->errorResponse('غير مصرح لك بإضافة درس', 403);
        }

        $section = Section::findOrFail($id);
        $section->update($request->validated());
        return $this->successResponse(new SectionResource($section), 'تم تحديث السيكشن بنجاح');
    }

    public function destroy($id)
    {
        if (!in_array(Auth::user()->role, ['admin', 'trainer'])) {
            return $this->errorResponse('غير مصرح لك بإضافة درس', 403);
        }

        $section = Section::findOrFail($id);
        $section->delete();
        return $this->successResponse(null, 'تم حذف السيكشن بنجاح');
    }
}
