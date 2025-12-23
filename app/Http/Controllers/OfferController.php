<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Http\Resources\OfferResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Offer\StoreOfferRequest;
use App\Http\Requests\Offer\UpdateOfferRequest;

class OfferController extends Controller
{
    use ApiResponseTrait;

    /**
     * 🟢 عرض كل العروض
     */
    public function index(Request $request)
    {
        $offers = Offer::with('offerable')->latest();
        $search = $request->search;

        if ($request->filled('search')) {
            $offers->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('discount', 'like', "%{$search}%")
                    ->orWhere('offerable_type', 'like', "%{$search}%");
            });
        }

   // ✅ فلترة النوع بشكل مستقل
    if ($request->filled('type')) {
        $type = match ($request->type) {
            'product' => \App\Models\Product::class,
            'meetup'  => \App\Models\Meetup::class,
            'course'  => \App\Models\Course::class,
            default   => null,
        };

        if ($type) {
            $offers->where('offerable_type', $type);
        }
    }

    
        $offers = $offers->get();

        return $this->successResponse(
            OfferResource::collection($offers),
            __('offer.index_success'),
            200
        );
    }

    /**
     * 🟢 إنشاء عرض جديد (Admin فقط)
     */
    public function store(StoreOfferRequest $request)
    {
        $validated = $request->validated();

        // 🧩 تحديد الموديل المناسب حسب النوع
        $modelClass = match ($request->offerable_type) {
            'product' => \App\Models\Product::class,
            'meetup'  => \App\Models\Meetup::class,
            'lesson'  => \App\Models\Lesson::class,
            'course'  => \App\Models\Course::class,
            default   => abort(422, 'Invalid offerable type'),
        };

        // 🧩 البحث عن العنصر المرتبط
        $model = $modelClass::findOrFail($request->offerable_id);

        $validated['offerable_type'] = $modelClass;
        $validated['offerable_id']   = $model->id;

        // 📷 رفع الصورة
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('offers', 'public');
        }

        // 🟢 إنشاء العرض
        $offer = Offer::create($validated);

        return $this->successResponse(
            new OfferResource($offer),
            __('offer.store_success'),
            201
        );
    }


    /**
     * 🟡 عرض تفاصيل عرض معين
     */
    public function show(Offer $offer)
    {
        return $this->successResponse(
            new OfferResource($offer->load('offerable')),
            __('offer.show_success'),
            200
        );
    }

    /**
     * 🟢 تحديث عرض (Admin فقط)
     */
    public function update(UpdateOfferRequest $request, Offer $offer)
    {
        $validated = $request->validated();

        // ✅ لو فيه صورة جديدة نحدّثها
        if ($request->hasFile('image')) {
            // حذف القديمة لو موجودة
            if ($offer->image && Storage::disk('public')->exists($offer->image)) {
                Storage::disk('public')->delete($offer->image);
            }

            $validated['image'] = $request->file('image')->store('offers', 'public');
        }

        $offer->update($validated);

        return $this->successResponse(
            new OfferResource($offer->load('offerable')),
            __('offer.update_success'),
            200
        );
    }

    /**
     * 🔴 حذف عرض (Admin فقط)
     */
    public function destroy(Offer $offer)
    {
        // ✅ حذف الصورة من التخزين لو موجودة
        if ($offer->image && Storage::disk('public')->exists($offer->image)) {
            Storage::disk('public')->delete($offer->image);
        }

        $offer->delete();

        return $this->successResponse(
            null,
            __('offer.delete_success'),
            200
        );
    }
}
