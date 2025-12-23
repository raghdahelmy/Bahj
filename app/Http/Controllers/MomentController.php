<?php

namespace App\Http\Controllers;

use App\Models\Moment;
use Illuminate\Http\Request;

class MomentController extends Controller
{
   public function index()
{
    return Moment::all()->map(function($moment){
        return [
            'id' => $moment->id,
            'image' => $moment->image_url, // من الـ accessor
        ];
    });
}

public function store(Request $request)
{
    $validated = $request->validate([
        'image' => 'required|image'
    ]);

    $image = $request->file('image')->store('moments', 'public');

    $validated['image'] = $image;

    $moment = Moment::create($validated);

    return [
        'id' => $moment->id,
        'image' => $moment->image_url,
    ];
}


    public function destroy($id)
    {
        Moment::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
