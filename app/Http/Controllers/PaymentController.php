<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use App\Models\RentalBooking;
use App\Models\TripSubscription;
use App\Services\EdfaPayService;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    use ApiResponseTrait;

    /**
     * 🔹 بدء عملية الدفع
     */
    public function initiatePayment(Request $request)
    {
        $request->validate([
            'type' => 'required|in:order,subscription,trip_subscription,rental_booking',
            'id'   => 'required|integer',
            'method' => 'nullable|string|in:edfa_pay,cash,visa',
        ]);

        $user = Auth::user();
        $type = $request->type;
        $id = $request->id;
        $method = $request->method ?? 'edfa_pay';

        // 🟢 نحدد العنصر والمبلغ المطلوب دفعه
        switch ($type) {
            case 'order':
                $model = Order::where('user_id', $user->id)->findOrFail($id);
                $amount = $model->total_price;
                break;

            case 'subscription':
                $model = Subscription::where('user_id', $user->id)->findOrFail($id);
                $amount = $model->lesson->price ?? 0;
                break;

            case 'trip_subscription':
                $model = TripSubscription::where('user_id', $user->id)->findOrFail($id);
                $amount = $model->total_price;
                break;

            case 'rental_booking':
                $model = RentalBooking::where('user_id', $user->id)->findOrFail($id);
                $amount = $model->total_price;
                break;

            default:
                return $this->errorResponse('نوع الدفع غير مدعوم', 400);
        }

        // 🟢 إنشاء سجل الدفع
        $payment = Payment::create([
            'user_id' => $user->id,
            'amount' => $amount,
            'method' => $method,
            'status' => 'pending',
            'subscription_id' => $type === 'subscription' ? $id : null,
            'trip_subscription_id' => $type === 'trip_subscription' ? $id : null,
            'rental_booking_id' => $type === 'rental_booking' ? $id : null,
            'order_id' => $type === 'order' ? $id : null,
            'gateway' => 'edfapay',
        ]);

        // 🟢 استدعاء خدمة الدفع
        $service = new EdfaPayService();
        $paymentUrl = $service->initiatePayment($payment);

        if (!$paymentUrl) {
            return $this->errorResponse('فشل بدء عملية الدفع. تحقق من الإعدادات أو الرد من البوابة.', 500);
        }

        return $this->successResponse([
            'payment_id' => $payment->id,
            'payment_url' => $paymentUrl,
        ], 'تم بدء عملية الدفع بنجاح', 201);
    }

    /**
     * 🔹 استقبال رد الدفع (Callback من البوابة)
     */
    public function callback(Request $request)
    {
        Log::info('📥 EdfaPay Callback Data:', $request->all());

        $orderId = $request->input('order_id'); // رقم الدفع اللي إحنا بعتناه
        $result = strtoupper($request->input('result', $request->input('status', '')));

        if (!$orderId || !$result) {
            return $this->errorResponse('بيانات غير مكتملة من بوابة الدفع', 400);
        }

        // 🔍 نجيب الـ Payment
        $payment = Payment::where('id', $orderId)->first();

        if (!$payment) {
            Log::warning('❌ Payment not found for order_id: ' . $orderId);
            return $this->errorResponse('عملية الدفع غير موجودة', 404);
        }

        // 🧠 نحدد الحالة الجديدة
        switch ($result) {
            case 'SUCCESS':
            case 'SETTLED':
            case 'ACCEPTED':
                $status = 'paid';
                break;

            case 'DECLINED':
            case 'ERROR':
                $status = 'failed';
                break;

            case 'PENDING':
            case 'PREPARE':
            case 'REDIRECT':
                $status = 'pending';
                break;

            default:
                $status = 'unknown';
        }

        // ✅ تحديث سجل الدفع
        $payment->update([
            'status' => $status,
            'payment_id' => $request->input('trans_id'),
            'meta' => json_encode($request->all(), JSON_UNESCAPED_UNICODE),
        ]);

        // 🔁 لو الدفع تم بنجاح
        if ($status === 'paid') {
            if ($payment->order) {
                $payment->order->update(['status' => 'paid']);
    //             $affiliate = $payment->affiliate;
    //             if ($affiliate) {
    //                 // زيادة عدد مرات الشراء فقط بعد الدفع
    // $payment->affiliate->increment('sales', 1);
                
                // ✅ تقليل المخزون لكل منتج
                foreach ($payment->order->items as $item) {
                    if ($item->product) {
                        $item->product->decreaseStock($item->quantity);
                    }
                }
            } elseif ($payment->subscription) {
                $payment->subscription->update(['status' => 'active']);
            } elseif ($payment->tripSubscription) {
                $payment->tripSubscription->update(['status' => 'confirmed']);
            } elseif ($payment->rentalBooking) {
                $payment->rentalBooking->update(['status' => 'confirmed']);
            }
        }


        Log::info('✅ EdfaPay Payment Updated:', [
            'payment_id' => $payment->id,
            'status' => $status,
            'result' => $result,
        ]);

        return $this->successResponse([
            'payment_id' => $payment->id,
            'status' => $status,
            'gateway_status' => $result,
        ], 'تم تحديث حالة الدفع بنجاح', 200);
    }
}
