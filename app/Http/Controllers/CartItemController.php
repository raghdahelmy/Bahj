<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\ApiResponseTrait;
use App\Http\Resources\CartItemResource;

class CartItemController extends Controller
{
    use ApiResponseTrait;

    //  إضافة منتج للسلة
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'nullable|integer|min:1',
        ]);

        $user = Auth::user();
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        $product = Product::findOrFail($request->product_id);

        // تحقق هل المنتج موجود بالفعل
        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            return $this->errorResponse(__('cart.already_exists'), 409);
        }

        $item = $cart->items()->create([
            'product_id' => $product->id,
            'quantity'   => $request->quantity ?? 1,
            'price'      => $product->price,
        ]);

        // تحديث التوتال
        $cart->update(['total' => $cart->calculateTotal()]);

        return $this->successResponse(
            new CartItemResource($item),
            __('cart.store_success'),
            201
        );
    }

    //  تعديل كمية منتج
  public function update(Request $request, $id)
{
    $cartItem = CartItem::find($id); 
    if (!$cartItem) {
        return $this->errorResponse(__('cart.not_found'), 404);
    }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $this->authorizeCartItem($cartItem);


        $cartItem->update(['quantity' => $request->quantity]);
        $cartItem->cart->update(['total' => $cartItem->cart->calculateTotal()]);

        return $this->successResponse(
            new CartItemResource($cartItem),
            __('cart.update_success')
        );
    }

    //  حذف منتج من السلة
    public function destroy(CartItem $cartItem)
    {
        $this->authorizeCartItem($cartItem);

        $cart = $cartItem->cart;
        $cartItem->delete();
        $cart->update(['total' => $cart->calculateTotal()]);

        return $this->successResponse(null, __('cart.delete_success'));
    }

    //  تأكيد أن العنصر يخص المستخدم الحالي
    protected function authorizeCartItem(CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403, __('cart.unauthorized'));
        }
    }
}
