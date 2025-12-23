<?php

namespace App\Traits;

use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

trait ApiResponseTrait
{
  protected function successResponse($data = null, $message = 'تم بنجاح', $code = 200)
{
    // لو $data عبارة عن AnonymousResourceCollection + paginator
    if ($data instanceof AnonymousResourceCollection &&
        $data->resource instanceof AbstractPaginator) {

        // هنا بنستخدم additional() علشان نضيف الـ status والـ message فوق الـ pagination structure
        return $data->additional([
            'status' => $code,
            'message' => $message,
        ]);
    }

    // 🟢 الحالة العادية (data عادية، مش paginated)
    return response()->json([
        'status' => $code,
        'message' => $message,
        'data' => $data,
    ], $code);
}

    protected function errorResponse($message = 'حدث خطأ ما', $code = 400)
    {
        return response()->json([
            'status' => $code,
            'message' => $message,
        ], $code);
    }
}
