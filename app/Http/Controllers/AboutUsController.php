<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    use ApiResponseTrait;

    public function show()
    {
        $about = AboutUs::first();

        return $this->successResponse($about, "تم جلب البيانات بنجاح", 200);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);
        $about = AboutUs::first();
        if (!$about) {
            $about = AboutUs::create($validated);
        } else {
            $about->update($validated);
            return $this->successResponse($about, "تم التعديل بنجاح", 200);
        }
    }
}
