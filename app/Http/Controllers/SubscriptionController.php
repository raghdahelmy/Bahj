<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use App\Services\EdfaPayService;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    use ApiResponseTrait;

    // عرض كل الاشتراكات
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $subscriptions = Subscription::with(['lesson', 'user'])->get();
        } elseif ($user->isTrainer()) {
            // الترينر يشوف الاشتراكات الخاصة بالدروس بتاعته فقط
            $subscriptions = Subscription::whereHas('lesson', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->with(['lesson', 'user'])->get();
        } else {
            // اليوزر يشوف اشتراكاته فقط
            $subscriptions = Subscription::where('user_id', $user->id)
                ->with('lesson')
                ->get();
        }

        return $this->successResponse($subscriptions, 'عرض كل الاشتراكات', 200);
    }

    // إنشاء اشتراك جديد
    public function store(Request $request)
{
    $request->validate([
        'lesson_id' => 'required|exists:lessons,id',
    ]);

    $user = Auth::user();

    // 🔹 التأكد من عدم وجود اشتراك سابق
    $exists = Subscription::where('user_id', $user->id)
        ->where('lesson_id', $request->lesson_id)
        ->exists();

    if ($exists) {
        return $this->errorResponse('انت مشترك بالفعل في هذا الدرس', 409);
    }

    // 🔹 جلب الدرس لتحديد السعر
    $lesson = Lesson::findOrFail($request->lesson_id);
    $price = $lesson->price ?? 0;

    // 🔹 إنشاء الاشتراك
    $subscription = Subscription::create([
        'user_id'   => $user->id,
        'lesson_id' => $request->lesson_id,
        'status'    => 'pending',
    ]);

    // 🔹 إنشاء الدفع المرتبط بالاشتراك
    $payment = Payment::create([
        'user_id'         => $user->id,
        'subscription_id' => $subscription->id,
        'amount'          => $price,
        'gateway'         => 'EdfaPay',
        'status'          => 'pending',
        'currency'        => 'SAR',
    ]);

    // 🔹 استدعاء خدمة الدفع
    $paymentService = new EdfaPayService();
    $paymentUrl = $paymentService->initiatePayment($payment);

    // 🔁 تحديث الاشتراك بحالة الدفع أو رقم العملية (اختياري)
    $subscription->update(['payment_id' => $payment->id]);

    // ✅ الاستجابة النهائية
    return $this->successResponse(
        [
            'subscription' => $subscription,
            'payment_url'  => $paymentUrl,
        ],
        'تم إنشاء الاشتراك بنجاح، يمكنك الآن إتمام عملية الدفع',
        201
    );
}

    // عرض اشتراك واحد
    public function show(Subscription $subscription)
    {
        $user = Auth::user();

        if (
            !$user->isAdmin() &&
            !($user->isTrainer() && $subscription->lesson->user_id == $user->id) &&
            $subscription->user_id != $user->id
        ) {
            return $this->errorResponse('غير مصرح لك بعرض هذا الاشتراك', 403);
        }

        return $this->successResponse($subscription->load(['lesson', 'user']), 'عرض الاشتراك بنجاح', 200);
    }

    // تحديث حالة الاشتراك
    public function update(Request $request, Subscription $subscription)
    {
        $request->validate([
            'status' => 'required|in:pending,active,cancelled',
        ]);

        $user = Auth::user();

        if (!$user->isAdmin() && !($user->isTrainer() && $subscription->lesson->user_id == $user->id)) {
            return $this->errorResponse('غير مصرح لك بتحديث هذا الاشتراك', 403);
        }

        $subscription->update(['status' => $request->status]);

        return $this->successResponse($subscription, 'تم تحديث الاشتراك بنجاح', 200);
    }

    // حذف اشتراك
    public function destroy(Subscription $subscription)
    {
        $user = Auth::user();

        if (
            !$user->isAdmin() &&
            !($user->isTrainer() && $subscription->lesson->user_id == $user->id) &&
            $subscription->user_id != $user->id
        ) {
            return $this->errorResponse('غير مصرح لك بحذف هذا الاشتراك', 403);
        }

        $subscription->delete();

        return $this->successResponse(null, 'تم حذف الاشتراك بنجاح', 200);
    }



}
