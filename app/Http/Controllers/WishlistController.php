<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    use ApiResponseTrait;

    // 🟢 عرض العناصر
    public function index()
    {
        $user = Auth::user();
        $wishlists = Wishlist::with('wishable')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return $this->successResponse($wishlists, 'تم جلب العناصر بنجاح');
    }

    // 🟢 إضافة عنصر جديد
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:product,meetup,lesson,course',
            'id' => 'required|integer',
        ]);

        $user = Auth::user();

        // 🧩 تحديد الموديل المناسب حسب النوع
       $modelClass = match ($request->type) {
            'product' => \App\Models\Product::class,
            'meetup'    => \App\Models\Meetup::class,
            'course'  => \App\Models\Course::class,
        };


        $model = $modelClass::findOrFail($request->id);

        // 🛑 التحقق إن العنصر مش مضاف قبل كده
        $exists = Wishlist::where('user_id', $user->id)
            ->where('wishable_id', $model->id)
            ->where('wishable_type', $modelClass)
            ->exists();

        if ($exists) {
            return $this->errorResponse('هذا العنصر موجود بالفعل في الوِش ليست', 422);
        }

        // ➕ إنشاء المفضلة
        $wishlist = Wishlist::create([
            'user_id'       => $user->id,
            'wishable_id'   => $model->id,
            'wishable_type' => $modelClass,
        ]);

        return $this->successResponse($wishlist, 'تمت إضافة العنصر للوِش ليست بنجاح', 201);
    }

    // 🟡 حذف عنصر من الوِش ليست
 

    public function destroy($id)
{
    $user = Auth::user();

    $wishlist = Wishlist::find($id);

    if (!$wishlist) {
        return $this->errorResponse('هذا العنصر غير موجود', 404);
    }

    if ($wishlist->user_id !== $user->id) {
        return $this->errorResponse('غير مصرح لك بحذف هذا العنصر', 403);
    }

    $wishlist->delete();

    return $this->successResponse(null, 'تم حذف العنصر بنجاح');
}

}
