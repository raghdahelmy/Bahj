<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Lesson;

class SearchController extends Controller
{
    public function global(Request $request)
    {
        $query = $request->q;
        $type  = $request->type;

        if (!$query) {
            return response()->json(['message' => 'Search query required'], 400);
        }

        $results = [];

        // 1. بحث في الرحلات
        if (!$type || $type === 'trip') {
            $results['trips'] = Trip::where('name', 'like', "%$query%")
                                    ->get();
        }

        // 2. بحث في المنتجات
        if (!$type || $type === 'product') {
            $results['products'] = Product::where('name', 'like', "%$query%")
                                          ->get();
        }

        // 3. بحث في الدروس
        if (!$type || $type === 'lesson') {
            $results['lesson'] = Lesson::where('name', 'like', "%$query%")
                                        ->get();
        }

        // 4. بحث في العروض
        if (!$type || $type === 'offers') {
            $results['offers'] = Offer::where('title', 'like', "%$query%")
                                      ->get();
        }

        return response()->json($results);
    }
}