<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * 🔹 حفظ الـ FCM Token الخاص بالمستخدم
     */
    public function saveToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $user = $request->user();
        $user->fcm_token = $request->fcm_token;
        $user->save();

        return response()->json([
            'message' => '✅ تم حفظ الـ FCM Token بنجاح.',
            'token'   => $user->fcm_token,
        ]);
    }

    /**
     * 🔹 إرسال إشعار لمستخدمين + حفظه في قاعدة البيانات + استخدام Firebase v1 API
     */
    public function sendNotification(Request $request)
    {
        $request->validate([
            'title'    => 'required|string',
            'body'     => 'required|string',
            'user_ids' => 'required|array',
            'type'     => 'nullable|string',
        ]);

        // السماح فقط للمدير بإرسال الإشعارات
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => '🚫 غير مصرح لك بإرسال الإشعارات.'], 403);
        }

        $users = User::whereIn('id', $request->user_ids)
            ->whereNotNull('fcm_token')
            ->get();

        if ($users->isEmpty()) {
            return response()->json(['error' => '🚫 لا يوجد مستخدمين لديهم FCM Token صالح.'], 404);
        }

        // 🔸 حفظ الإشعارات في قاعدة البيانات
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'title'   => $request->title,
                'body'    => $request->body,
                'type'    => $request->type ?? 'general',
            ]);
        }

        // 🔸 إرسال الإشعارات عبر FirebaseService
        $responses = [];
        foreach ($users as $user) {
            $responses[$user->id] = FirebaseService::sendNotification(
                $user->fcm_token,
                $request->title,
                $request->body
            );
        }

        return response()->json([
            'message'   => '📩 تم إرسال الإشعارات وحفظها بنجاح.',
            'responses' => $responses,
        ]);
    }

    /**
     * 🔹 عرض كل الإشعارات الخاصة بالمستخدم الحالي
     */
    public function myNotifications(Request $request)
    {
        $notifications = Notification::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'data'  => $notifications,
            'count' => $notifications->count(),
        ]);
    }

    /**
     * 🔹 تعليم إشعار واحد كمقروء
     */
    public function markAsRead(Request $request, $id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$notification) {
            return response()->json(['error' => '❌ الإشعار غير موجود.'], 404);
        }

        $notification->update(['is_read' => true]);

        return response()->json([
            'message'      => '✅ تم تعليم الإشعار كمقروء.',
            'notification' => $notification,
        ]);
    }

    /**
     * 🔹 تعليم كل الإشعارات كمقروءة
     */
    public function markAllAsRead(Request $request)
    {
        Notification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'message' => '✅ تم تعليم جميع الإشعارات كمقروءة.',
        ]);
    }
}
