<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Traits\ApiResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    use ApiResponseTrait;

    // عرض كل المنتجات
    // عرض كل المنتجات
    public function index(Request $request)
    {
        $query = Product::with(['wishlists', 'offers','ratings.user'])->latest();
        $search = $request->search;

        if ($request->filled('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('price', 'like', "%{$search}%")
                    ->orWhereHas('ratings', function ($q1) use ($search) {
                        $q1->where('rate', 'like', "%{$search}%");
                    });
            });
        }



        if ($request->filled('price_min'))
            if ($request->filled('price_min')) {
                $query->where('price', '>=', $request->price_min);
            }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }
        if ($request->filled('rate_min')) {
            $query->whereHas('ratings', function ($q) use ($request) {
                $q->where('rate', '>=', $request->rate_min);
            });
        }

        if ($request->filled('rate_max')) {
            $query->whereHas('ratings', function ($q) use ($request) {
                $q->where('rate', '<=', $request->rate_max);
            });
        }

        if ($request->filled('rate')) {
            $query->whereHas('ratings', function ($q) use ($request) {
                $q->where('rate', '=', $request->rate);
            });
        }

        $products = $request->has('all') ? $query->get() : $query->paginate($request->input('per_page', 10));

        $data = ProductResource::collection($products);

        return $this->successResponse($data, __('product.products_index_success'), 200);
    }

    // عرض منتجات المستخدم الحالي فقط
    public function myProducts(Request $request)
    {
        $user = Auth::user();
        $query = Product::with(['wishlists', 'offers','ratings.user'])->where('user_id', $user->id)->latest();
        $search = $request->search;

        if ($request->filled('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('price', 'like', "%{$search}%")
                    ->orWhereHas('ratings', function ($q1) use ($search) {
                        $q1->where('rate', 'like', "%{$search}%");
                    });
            });
        }


        if ($request->filled('price_min'))
            if ($request->filled('price_min')) {
                $query->where('price', '>=', $request->price_min);
            }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }
        if ($request->filled('rate_min')) {
            $query->whereHas('ratings', function ($q) use ($request) {
                $q->where('rate', '>=', $request->rate_min);
            });
        }

        if ($request->filled('rate_max')) {
            $query->whereHas('ratings', function ($q) use ($request) {
                $q->where('rate', '<=', $request->rate_max);
            });
        }

        if ($request->filled('rate')) {
            $query->whereHas('ratings', function ($q) use ($request) {
                $q->where('rate', '=', $request->rate);
            });
        }
        $products = $request->has('all') ? $query->get() : $query->paginate($request->input('per_page', 10));

        $data = ProductResource::collection($products);

        return $this->successResponse($data, __('product.products_index_success'), 200);
    }

    // إنشاء منتج جديد (Admins only)
    public function store(StoreProductRequest $request)
    {
        $user = Auth::user();
        if (!Auth::user() || Auth::user()->role !== 'admin') {
            return $this->errorResponse(__('auth.unauthorized'), 403);
        }

        $dataValidated = $request->validated();
        $dataValidated['user_id'] = $user->id;


        // معالجة الصورة إذا موجودة
        if ($request->hasFile('img')) {
            $images = [];
            foreach ($request->file('img') as $file) {
                $path = $file->store('products', 'public');
                $images[] = $path;
            }
$dataValidated['img'] = $dataValidated['img'] ?? [];
        }


        $product = Product::create($dataValidated);
        $data = new ProductResource($product);
        return $this->successResponse($data, __('product.products_store_success'), 201);
    }

    // عرض منتج واحد

    public function show(Product $product)
{
     $product->load(['wishlists', 'offers','ratings.user']);
    return $this->successResponse(
        new ProductResource($product),
        __('product.products_show_success'),
        200
    );
}

public function related(Product $product)
{
    $related = Product::where('id', '!=', $product->id)
        ->where(function ($q) use ($product) {
            $q->where('type_id', $product->type_id)
                ->orWhere('age_type', $product->age_type)
                ->orWhere('level', $product->level);
        })
        ->orderByRaw('ABS(price - ?) ASC', [$product->price])
        ->take(4)
        ->get();

    return $this->successResponse(
        ProductResource::collection($related),
        __('product.products_related_success'),
        200
    );
}


    // تحديث منتج (Admins only)
    public function update(UpdateProductRequest $request, Product $product)
    {
        if (!Auth::user() || Auth::user()->role !== 'admin') {
            return $this->errorResponse(__('auth.unauthorized'), 403);
        }

        $dataValidated = $request->validated();

        // معالجة الصورة إذا موجودة
        if ($request->hasFile('img')) {

            // حذف الصور القديمة إذا موجودة
            if ($product->img && is_array($product->img)) {
                foreach ($product->img as $oldImage) {
                    if (Storage::disk('public')->exists($oldImage)) {
                        Storage::disk('public')->delete($oldImage);
                    }
                }
            }

            // رفع الصور الجديدة
            $images = [];
            foreach ($request->file('img') as $file) {
                $path = $file->store('products', 'public');
                $images[] = $path;
            }
            $dataValidated['img'] = $images;
        }

        $product->update($dataValidated);
        $data = new ProductResource($product);
        return $this->successResponse($data, __('product.products_update_success'), 200);
    }

    // حذف منتج (Admins only)
    public function destroy(Product $product)
    {
        if (!Auth::user() || Auth::user()->role !== 'admin') {
            return $this->errorResponse(__('auth.unauthorized'), 403);
        }

        if ($product->img && is_array($product->img)) {
            foreach ($product->img as $oldImage) {
                if (Storage::disk('public')->exists($oldImage)) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
        }

        $product->delete();
        $data = null;
        return $this->successResponse($data, __('product.products_delete_success'), 200);
    }

    public function higherRate()
{
    $products = Product::with(['wishlists', 'offers', 'ratings.user'])
        ->withAvg('ratings', 'rate')        
        ->orderByDesc('ratings_avg_rate')   
        ->get();

    return ProductResource::collection($products);
}


public function availableNow(){

$query=Product::with(['wishlists', 'offers', 'ratings.user'])
->where('quantity','>', 0)->latest()->get();
    return ProductResource::collection($query);

}
}


