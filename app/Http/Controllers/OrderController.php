<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Services\EdfaPayService;
use App\Traits\ApiResponseTrait;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\OrderResource;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;

class OrderController extends Controller
{
    use ApiResponseTrait;

    /**
     *  عرض كل الطلبات الخاصة بالمستخدم الحالي
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $per_page = $request->input('per_page', 10);
        $orders = Order::with('items.product')
            ->where('user_id', $user->id)
            ->paginate($per_page);

        $data = OrderResource::collection($orders);
        $message = __('order.index_success');

        return $this->successResponse($data, $message, 200);
    }

    public function store(StoreOrderRequest $request)
    {
        $validated = $request->validated();

        // 🔹 إنشاء الطلب الأساسي
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => 0,
            'status' => 'pending',
            'shipping_name' => $validated['shipping_name'],
            'shipping_phone' => $validated['shipping_phone'],
            'shipping_address' => $validated['shipping_address'],
            'shipping_city' => $validated['shipping_city'],
        ]);

        // 🔹 حساب الإجمالي وإنشاء العناصر
        $total = 0;
        foreach ($validated['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);
            $price = $product->price;
            $totalItem = $price * $item['quantity'];

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $price,
                'total' => $totalItem,
            ]);

            $total += $totalItem;

            // 🔔 إرسال إشعار لصاحب المنتج
            if ($product->user_id) {
                $seller = User::find($product->user_id);

                if ($seller) {
                    // حفظ الإشعار في قاعدة البيانات
                    Notification::create([
                        'user_id' => $seller->id,
                        'title' => '🛒 تم استلام طلب جديد',
                        'body'  => 'قام المستخدم ' . Auth::user()->name . ' بطلب منتجك: ' . $product->name,
                        'type'  => 'new_order',
                    ]);

                    // إرسال إشعار عبر FCM
                    if ($seller->fcm_token) {
                        FirebaseService::sendNotification(
                            $seller->fcm_token,
                            '🛒 طلب جديد',
                            'قام المستخدم ' . Auth::user()->name . ' بطلب منتجك: ' . $product->name
                        );
                    }
                }
            }
        }

        // 🔹 تحديث المجموع الكلي للطلب
        $order->update(['total_price' => $total]);

        $affiliateId = $request->input('affiliate_id', null);

        // 🔹 إنشاء سجل الدفع المرتبط بالطلب
        $payment = Payment::create([
            'user_id' => Auth::id(),
            'order_id' => $order->id,
            'gateway' => 'EdfaPay',
            'amount' => $total,
            'status' => 'pending',
            'currency' => 'SAR',
            'affiliate_id' => $affiliateId,
        ]);

        // 🔹 استدعاء خدمة الدفع
        $paymentService = new EdfaPayService();
        $paymentUrl = $paymentService->initiatePayment($payment);

        // 🔹 تجهيز الرد
        $data = [
            'order' => $order->load('items.product'),
            'payment_url' => $paymentUrl,
        ];

        $message = __('order.store_success');

        return $this->successResponse([
            'order' => new OrderResource($order->load('items.product')),
            'payment_url' => $paymentUrl,
        ], $message, 201);
    }

    /**
     * 🟢 عرض تفاصيل طلب معين
     */
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            $message = __('auth.unauthorized');
            return $this->errorResponse($message, 403);
        }

        $data = $order->load('items.product');
        $message = __('order.show_success');

        return $this->successResponse($data, $message, 200);
    }

    /**
     * 🟢 تحديث حالة الطلب (مثلاً: processing / completed / cancelled)
     */
    public function update(UpdateOrderRequest $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            $message = __('auth.unauthorized');
            return $this->errorResponse($message, 403);
        }

        $validated = $request->validated();

        $order->update($validated);

        $data = $order->load('items.product');
        $message = __('order.update_success');

        return $this->successResponse($data, $message, 200);
    }

    /**
     * 🟢 حذف طلب
     */
    public function destroy(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            $message = __('auth.unauthorized');
            return $this->errorResponse($message, 403);
        }

        $order->delete();

        $message = __('order.delete_success');

        return $this->successResponse(null, $message, 200);
    }
}
