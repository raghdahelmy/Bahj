<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Traits\ApiResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    use ApiResponseTrait;

    public function index()
    {
        $categories = Category::with('course')->latest()->paginate(10);
        $data = CategoryResource::collection($categories);
        return $this->successResponse($data, __('category.categories_index_success'), 200);
    }

   public function store(StoreCategoryRequest $request)
{
    if (!Auth::user() || Auth::user()->role !== 'admin') {
        return $this->errorResponse(__('auth.unauthorized'), 403);
    }

    // ناخد الداتا من الفاليديشن
    $data = $request->validated();

    // رفع الصورة لو موجودة
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('categories', 'public');
        $data['image'] = $path;
    }

    // نعمل إنشاء الكاتيجوري بالداتا الجديدة
    $category = Category::create($data);

    return $this->successResponse(
        new CategoryResource($category),
        __('category.categories_store_success'),
        201
    );
}


    public function show(Category $category)
    {
        $data = new CategoryResource($category);
        return $this->successResponse($data, __('category.categories_show_success'), 200);
    }

    
public function update(UpdateCategoryRequest $request, Category $category)
{
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return $this->errorResponse(__('auth.unauthorized'), 403);
    }

    // أخذ البيانات المصدقة
    $data = $request->validated();

    // التعامل مع رفع الصورة
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('categories', 'public');
        $data['image'] = $path;
    }

    // تحديث الكاتيجوري
    $category->update($data);

    // إعادة تحميل البيانات
    $category->refresh();

    // تحويل البيانات للـ API Resource
    $responseData = new CategoryResource($category);

    return $this->successResponse($responseData, __('category.categories_update_success'), 200);
}



    public function destroy(Category $category)
    {
        if (!Auth::user() || Auth::user()->role !== 'admin') {
            return $this->errorResponse(__('auth.unauthorized'), 403);
        }

        $category->delete();
        return $this->successResponse(null, __('category.categories_delete_success'), 200);
    }
}
