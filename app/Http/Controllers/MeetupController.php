<?php

namespace App\Http\Controllers;

use App\Models\Meetup;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Http\Resources\MeetupResource;
use App\Http\Requests\Meetup\StoreMeetupRequest;
use App\Http\Requests\Meetup\UpdateMeetupRequest;
use Carbon\Carbon;

class MeetupController extends Controller
{
    use ApiResponseTrait;

public function index()
{
    $meetups = Meetup::with(['wishlists','offers','ratings.user'])->latest()->get();  // أو غيري الرقم حسب ما تحتاجي

    return $this->successResponse(
        MeetupResource::collection($meetups)
    );
}

    public function store(StoreMeetupRequest $request)
    {
        $data = $request->validated();

        // ✅ رفع الصورة
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('meetups', 'public');
        }

        // ✅ Default status
        $data['status'] = $data['status'] ?? 'draft';

        $meetup = Meetup::create($data);

        return $this->successResponse(
            new MeetupResource($meetup),
            'تم إنشاء الفعالية بنجاح',
            201
        );
    }

  public function show($id)
{
    $meetup = Meetup::with(['wishlists','offers', 'ratings.user'])->findOrFail($id);

    return $this->successResponse(
        new MeetupResource($meetup)
    );
}


    public function update(UpdateMeetupRequest $request, $id)
    {
        $meetup = Meetup::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('meetups', 'public');
        }

        $meetup->update($data);

        return $this->successResponse(
            new MeetupResource($meetup),
            'تم تحديث الفعالية بنجاح'
        );
    }

    public function destroy($id)
    {
        Meetup::findOrFail($id)->delete();

        return $this->successResponse(null, 'تم حذف الفعالية');
    }

  public function available()
{
    $today = Carbon::today();

    $meetups = Meetup::with(['wishlists', 'offers', 'ratings.user'])
        ->whereDate('start_date', '>=', $today)
        ->whereColumn('booked_tickets', '<', 'total_tickets') // المتاح
        ->orderBy('start_date')
        ->get();

    return $this->successResponse(
        MeetupResource::collection($meetups),
        'تم جلب الفعاليات المتاحة'
    );
}

 public function related(Meetup $meetup)
{
    $related = Meetup::where('id', '!=', $meetup->id)
        ->where(function ($q) use ($meetup) {
            $q->where('type', $meetup->type)
                ->orWhere('age_type', $meetup->age_type);
                
        })
        ->orderByRaw('ABS(price - ?) ASC', [$meetup->price])
        ->take(4)
        ->get();

    return $this->successResponse(
    MeetupResource::collection($related),
        'تم عرض المشابهه بنجاح',
        200
    );
}
}