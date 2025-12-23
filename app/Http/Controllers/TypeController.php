<?php

namespace App\Http\Controllers;


use App\Models\Type;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Http\Resources\TypeResource;
use App\Http\Requests\Type\StoreTypeRequest;
use App\Http\Requests\Type\UpdateTypeRequest;

class TypeController extends Controller
{
    use ApiResponseTrait;

    public function index()
    {
        $types = Type::all();
        return $this->successResponse(TypeResource::collection($types));
    }


    public function show($id)
    {
        $type = Type::findOrFail($id);
        return $this->successResponse(new TypeResource($type));
    }

    public function store(StoreTypeRequest $request)
{
    if (auth()->user()->role !== 'admin') {
        return $this->errorResponse('غير مصرح لك بإنشاء فئة', 403);
    }

    $data = $request->validated();

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('types', 'public');
    }

    $type = Type::create($data);

    return $this->successResponse(new TypeResource($type), 'تم إنشاء الفئة بنجاح', 201);
}

public function update(UpdateTypeRequest $request, $id)
{
    $type = Type::findOrFail($id);

    if (auth()->user()->role !== 'admin') {
        return $this->errorResponse('غير مصرح لك بتعديل الفئة', 403);
    }

    $data = $request->validated();

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('types', 'public');
    }

    $type->update($data);

    return $this->successResponse(new TypeResource($type), 'تم تحديث الفئة بنجاح');
}

public function destroy($id)
{
    $type = Type::findOrFail($id);

    if (auth()->user()->role !== 'admin') {
        return $this->errorResponse('غير مصرح لك بحذف الفئة', 403);
    }

    $type->delete();

    return $this->successResponse(null, 'تم حذف الفئة بنجاح');
}

}
