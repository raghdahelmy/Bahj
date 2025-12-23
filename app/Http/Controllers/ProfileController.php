<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\ApiResponseTrait;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Profile\UpdateProfileRequest;

class ProfileController extends Controller
{
    use ApiResponseTrait;

    /**
     * عرض بيانات بروفايل حسب الـ id (Admin فقط)
     */
    public function show($id)
    {
        $user = Auth::user();

        // السماح للـ Admin فقط
        if (!$user->isAdmin()) {
            return $this->errorResponse(__('profilemessage.unauthorized'), 403);
        }

        $profile = User::find($id);

        if (!$profile) {
            return $this->errorResponse(__('profilemessage.profile_not_found'), 404);
        }

        return $this->successResponse(new UserResource($profile), __('profilemessage.profile_fetched'));
    }

    /**
     * تحديث بروفايل المستخدم الحالي
     */
  public function update(UpdateProfileRequest $request)
{
    $user = Auth::user();
    $validated = $request->validated();

    // رفع الصورة لو موجودة
    if ($request->hasFile('avatar')) {
        $path = $request->file('avatar')->store('avatars', 'public');
        $validated['avatar'] = $path;
    }

    // تحديث بيانات المستخدم مباشرة
    $user->update($validated);

    return $this->successResponse(new UserResource($user), __('profilemessage.profile_updated'));
}


    /**
     * عرض كل البروفايلات (Admin) أو بروفايل المستخدم الحالي (User)
     */
    public function index()
    {
        $user = Auth::user();
        // يوزر عادي: يرجع بروفايليه فقط
        if (!$user) {
            return $this->errorResponse(__('profilemessage.profile_not_found'), 404);
        }

        return $this->successResponse(new UserResource($user), __('profilemessage.profile_fetched'));
    }

    public function adminIndex()
    {

        $user = Auth::user();

        if ($user->isAdmin()) {
            $profiles = User::all();
            return $this->successResponse(UserResource::collection($profiles), __('profilemessage.profiles_fetched'));
        }
        return $this->errorResponse(__('profilemessage.profile_not_found'), 404);
    }
}
