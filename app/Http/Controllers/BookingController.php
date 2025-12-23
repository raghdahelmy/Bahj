<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Meetup;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Http\Resources\BookingResource;

class BookingController extends Controller
{
    use ApiResponseTrait;

 
    public function index()
    {
        $user = auth()->user();

        if ($user->role == 'admin') {
            $bookings = Booking::with('meetup', 'user')->latest()->get();
        } else {
            $bookings = Booking::where('user_id', $user->id)
                ->with('meetup')
                ->latest()
                ->get();
        }

        return $this->successResponse(
            BookingResource::collection($bookings),
            'تم جلب الحجوزات بنجاح'
        );
    }

   
    public function myMeetupBookings()
    {
        $user = auth()->user();

        $bookings = Booking::whereHas('meetup', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->with('meetup', 'user')
        ->latest()
        ->get();

        return $this->successResponse(
            BookingResource::collection($bookings),
            'تم جلب حجوزات فعالياتك بنجاح'
        );
    }

   public function store(Request $request, $meetup_id)
{
    $meetup = Meetup::findOrFail($meetup_id);

    // ❌ لو الفعالية ممتلئة
    if ($meetup->is_full) {
        return $this->errorResponse('لا يوجد مقاعد متاحة');
    }

    // ❌ لو المستخدم حجز قبل كده على نفس الفعالية
    $alreadyBooked = Booking::where('meetup_id', $meetup_id)
        ->where('user_id', auth()->id())
        ->whereIn('status', ['pending', 'confirmed']) // سواء قيد الانتظار أو تم التأكيد
        ->exists();

    if ($alreadyBooked) {
        return $this->errorResponse('أنت حجزت بالفعل في هذه الفعالية');
    }

    $data = $request->validate([
        'beneficiary_name' => 'required|string',
        'age' => 'required|integer|min:1',
        'national_id' => 'required|string',

        'has_disease' => 'required|boolean',
        'needs_companion' => 'required|boolean',

        'phone' => 'nullable|string',
        'address' => 'nullable|string',
        'source' => 'nullable|string',
        'notes' => 'nullable|string',
    ]);

    // ✅ كل الحجز يكون pending وينتظر موافقة الأدمن
    $data['status'] = 'pending';
    $data['meetup_id'] = $meetup_id;
    $data['user_id'] = auth()->id();

    $booking = Booking::create($data);

    return $this->successResponse($booking, 'تم إرسال طلب الحجز وينتظر مراجعة الإدارة');
}


   
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            return $this->errorResponse('غير مسموح لك حذف هذا الحجز', 403);
        }

        $booking->delete();

        return $this->successResponse(null, 'تم حذف الحجز بنجاح');
    }

  
    public function approve($id)
    {
        $booking = Booking::findOrFail($id);

        if (auth()->user()->role !== 'admin') {
            return $this->errorResponse('غير مصرح لك', 403);
        }

        // ❌ لو الفعالية أصبحت ممتلئة
        if ($booking->meetup->is_full) {
            return $this->errorResponse('لا يوجد مقاعد متاحة');
        }

        $booking->update([
            'status' => 'confirmed'
        ]);

        $booking->meetup->increment('booked_tickets');

        return $this->successResponse(null, 'تمت الموافقة على الحجز بنجاح');
    }
}
