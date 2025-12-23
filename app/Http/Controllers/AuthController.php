<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Password;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\RegisterWithDocsRequest;

class AuthController extends Controller
{
    use ApiResponseTrait;

    /**
     * ✅ تسجيل مستخدم عادي (role = user)
     */
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        // نثبّت الدور دايمًا user — ممنوع يختاره بنفسه
        $data['role'] = 'user';

        // تشفير الباسورد
        $data['password'] = Hash::make($data['password']);

        // المستخدم العادي بيكون approved تلقائيًا
        $data['approval_status'] = 'approved';

        // إنشاء المستخدم
        $user = User::create($data);


        // إنشاء توكن للمستخدم
        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse([
            'token' => $token,
            'user' => new UserResource($user)
        ], __('auth.register_success'), 201);
    }


    /**
     * ✅ تسجيل مزود خدمة (boat_owner أو trainer)
     */
    public function registerWithDocs(RegisterWithDocsRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        // حفظ صورة البطاقة
        if ($request->hasFile('id_image')) {
            $data['id_image'] = $request->file('id_image')->store('ids', 'public');
        }

        // حفظ ملف الرخصة
        if ($request->hasFile('license_file')) {
            $data['license_file'] = $request->file('license_file')->store('licenses', 'public');
        }

        // حفظ الملف الإضافي (اختياري)
        if ($request->hasFile('additional_file')) {
            $data['additional_file'] = $request->file('additional_file')->store('additional', 'public');
        }

        // الحالة الافتراضية "pending" إلى أن يوافق الأدمن
        $data['approval_status'] = 'pending';

        $user = User::create($data);
     
        $token = $user->createToken('auth_token')->plainTextToken;

        
// ✅ بعد إنشاء المستخدم الجديد
$admins = User::where('role', 'admin')
    ->whereNotNull('fcm_token')
    ->get();

if ($admins->isNotEmpty()) {
    foreach ($admins as $admin) {
        // احفظ الإشعار في قاعدة البيانات
        Notification::create([
            'user_id' => $admin->id,
            'title' => '🆕 تسجيل مستخدم جديد',
            'body'  => 'قام المستخدم ' . $user->name . ' بالتسجيل في التطبيق.',
            'type'  => 'user_registered',
        ]);

      
    }
}


        return $this->successResponse([
            'token' => $token,
            'user' => new UserResource($user),
        ], __('auth.register_pending'), 201);
    }

    /**
     * ✅ تسجيل الدخول
     */
    public function login(LoginRequest $request)
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->errorResponse(__('auth.invalid_credentials'), 401);
        }

        $user = Auth::user();

        // رفض تسجيل الدخول لو الحساب لسه pending
        if ($user->approval_status === 'pending') {
            return $this->errorResponse(__('auth.account_pending'), 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse([
            'token' => $token,
            'user' => new UserResource($user)
        ], __('auth.login_success'), 200);
    }

    /**
     * ✅ تسجيل الخروج
     */
    public function logout()
    {
        Auth::user()->tokens()->delete();
        return $this->successResponse(null, __('auth.logout_success'), 200);
    }


    public function changePassword(ChangePasswordRequest $request)
    {
        $user = Auth::user();

        // تحقق من الباسورد الحالي
        if (!Hash::check($request->current_password, $user->password)) {
            return $this->errorResponse('كلمة المرور الحالية غير صحيحة.', 422);
        }

        // تحديث الباسورد
        $user->password = Hash::make($request->new_password);
        $user->save();

        return $this->successResponse(null, 'تم تغيير كلمة المرور بنجاح.');
    }


    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        $otp = rand(100000, 999999); // كود عشوائي 6 أرقام

        // حفظ الكود في الكاش لمدة 15 دقيقة
        Cache::put('reset_' . $user->email, $otp, now()->addMinutes(15));

        // إرسال البريد
        Mail::send('emails.reset_code', ['code' => $otp], function ($message) use ($user) {
            $message->to($user->email)
                ->subject('رمز إعادة تعيين كلمة المرور');
        });

        return $this->successResponse(null, 'تم إرسال رمز التحقق إلى بريدك الإلكتروني.');
    }


    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|numeric',
        ]);

        $cachedCode = Cache::get('reset_' . $request->email);

        if ($cachedCode && $cachedCode == $request->otp) {
            return $this->successResponse(null, 'رمز التحقق صحيح.');
        }

        return $this->errorResponse('رمز التحقق غير صحيح أو منتهي الصلاحية.', 422);
    }

    public function resetPasswordWithOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|numeric',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $cachedCode = Cache::get('reset_' . $request->email);

        if (!$cachedCode || $cachedCode != $request->otp) {
            return $this->errorResponse('رمز التحقق غير صالح أو منتهي الصلاحية.', 422);
        }

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        Cache::forget('reset_' . $request->email);

        return $this->successResponse(null, 'تم تحديث كلمة المرور بنجاح.');
    }



    /**
     * ✅ تحديث الرول (للأدمن فقط)
     */
    public function updateRole(Request $request, User $user)
    {
        $admin = Auth::user();

        if (!$admin->isAdmin()) {
            return $this->errorResponse(__('auth.unauthorized'), 403);
        }

        $request->validate([
            'role' => 'required|in:admin,trainer,boat_owner,user'
        ]);

        $user->role = $request->role;
        $user->save();

        return $this->successResponse(new UserResource($user), __('auth.role_updated'), 200);
    }


    /**
     * ✅ عرض المستخدمين حسب الحالة
     

    public function pendingUsers()
    {
        $this->authorizeAdmin();

        $users = User::where('approval_status', 'pending')->get();
        return $this->successResponse(
            UserResource::collection($users),
            __('auth.pending_users_list')
        );
    }

    public function approvedUsers()
    {
        $this->authorizeAdmin();

        $users = User::where('approval_status', 'approved')->get();
        return $this->successResponse(
            UserResource::collection($users),
            __('auth.approved_users_list')
        );
    }

    public function rejectedUsers()
    {
        $this->authorizeAdmin();

        $users = User::where('approval_status', 'rejected')->get();
        return $this->successResponse(
            UserResource::collection($users),
            __('auth.rejected_users_list')
        );
    }
*/
    public function allUsers()
    {
        $this->authorizeAdmin();
        $query = User::whereIn('role', ['admin', 'trainer', 'user']);
        $search = request('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = request('role')) {
            $query->where('role', $role);
        }


        if ($status = request('approval_status')) {
            $query->where('approval_status', $status);
        }

        $per_page = request()->input('per_page', 10);
        $users = $query->paginate($per_page);
        return $this->successResponse(
            UserResource::collection($users),
            __('auth.all_users_list')
        );
    }

    /**
     * 🔒 دالة مساعدة للتأكد أن المستخدم أدمن فقط
     */
    private function authorizeAdmin()
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            abort(403, __('auth.unauthorized_admin'));
        }
    }

    /**
     * ✅ موافقة أو رفض الأدمن على المستخدم
     */
    public function approveUser(Request $request, User $user)
    {
        $admin = Auth::user();

        if (!$admin->isAdmin()) {
            return $this->errorResponse(__('auth.unauthorized'), 403);
        }

        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $user->approval_status = $request->status;
        $user->save();

        return $this->successResponse(new UserResource($user), __('auth.approval_updated'), 200);
    }
}
