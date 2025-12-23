<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use App\Traits\ApiResponseTrait;
use App\Http\Resources\CartResource;

class CartController extends Controller
{
    use ApiResponseTrait;

    //  عرض السلة للمستخدم الحالي
    public function index()
    {
        $user = Auth::user();

        $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        $cart->load('items.product');

        return $this->successResponse(
            new CartResource($cart),
            __('cart.index_success')
        );
    }

    //  تفريغ السلة بالكامل
    public function clear()
    {
        $user = Auth::user();

        $cart = Cart::where('user_id', $user->id)->first();

        if ($cart) {
            $cart->items()->delete();
            $cart->update(['total' => 0]);
        }

        return $this->successResponse(null, __('cart.clear_success'));
    }
}
