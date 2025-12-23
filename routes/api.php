<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\MeetupController;
use App\Http\Controllers\MomentController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\VisionController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\CartItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SubscriptionController;



//Auth Controller:
Route::controller(AuthController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('provider/register', 'registerWithDocs');
    Route::post('login', 'login');
    Route::post('send-otp',  'sendOtp');
    Route::post('verify-otp', 'verifyOtp');
    Route::post('reset-password-otp', 'resetPasswordWithOtp');


    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', 'logout');
        Route::post('change-password', 'changePassword');
        Route::post('/users/{user}/role', 'updateRole');
        Route::post('/users/{user}/approve', 'approveUser');

        // ✅ دوال عرض المستخدمين للأدمن
        Route::get('/users/pending', 'pendingUsers');
        Route::get('/users/approved', 'approvedUsers');
        Route::get('/users/rejected', 'rejectedUsers');
        Route::get('/users/all', 'allUsers');
    });
});


//ProfileController:
Route::middleware('auth:sanctum')->controller(ProfileController::class)->group(function () {
    Route::get('/profile/{id}', 'show');
    Route::post('/profile', 'update');
    Route::get('/profile', 'index');
    Route::get('/allprofiles', 'adminIndex');
});



//Categories Controller:
Route::controller(CategoryController::class)->group(function () {
    Route::get('categories', 'index');
    Route::get('categories/{category}', 'show');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('categories', 'store');
        Route::post('categories/{category}', 'update');
        Route::delete('categories/{category}', 'destroy');
    });
});





//types e-commerce
Route::get('types', [TypeController::class, 'index']);
Route::get('types/{id}', [TypeController::class, 'show']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('types', [TypeController::class, 'store']);
    Route::put('types/{id}', [TypeController::class, 'update']);
    Route::delete('types/{id}', [TypeController::class, 'destroy']);
});

// Products Controller:
Route::controller(ProductController::class)->group(function () {
    Route::get('products', 'index');
    Route::get('products/higher-rate', 'higherRate');
    Route::get('products/available-now', 'availableNow');
    Route::get('products/{product}', 'show');



    // Get related products for a single product
    Route::get('products/{product}/related', 'related');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('products', 'store');
        Route::post('products/{product}', 'update');
        Route::delete('products/{product}', 'destroy');
        Route::get('/my-products', 'myProducts');
    });
});



//  CourseController
Route::controller(CourseController::class)->prefix('courses')->group(function () {

    // عرض كل الكورسات و كورس واحد → ممكن يكونوا عامين
    Route::get('/', 'index');
    Route::get('/{course}/related', 'related');
    Route::get('/{id}',  'show');

    // إنشاء، تحديث، حذف → محمي بـ auth:sanctum
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [CourseController::class, 'store']);
        Route::post('/{id}', [CourseController::class, 'update']);
        Route::delete('/{id}', [CourseController::class, 'destroy']);
    });
});


// Sections
Route::prefix('sections')->group(function () {

    // عرض كل السيكشنات و سيكشن واحد
    Route::get('/', [SectionController::class, 'index']);
    Route::get('/{id}', [SectionController::class, 'show']);

    // إنشاء، تحديث، حذف → محمي بـ auth:sanctum
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [SectionController::class, 'store']);
        Route::put('/{id}', [SectionController::class, 'update']);
        Route::delete('/{id}', [SectionController::class, 'destroy']);
    });
});


// Lessons Controller
Route::middleware('auth:sanctum')->prefix('lessons')->group(function () {
    Route::get('/', [LessonController::class, 'index']);
    Route::get('/{id}', [LessonController::class, 'show']);
    Route::post('/', [LessonController::class, 'store']);
    Route::put('/{id}', [LessonController::class, 'update']);
    Route::delete('/{id}', [LessonController::class, 'destroy']);
});




//Subscribtion Lesson Routes:
Route::middleware('auth:sanctum')->group(function () {

    Route::controller(SubscriptionController::class)->group(function () {

        Route::get('/subscriptions', 'index');
        Route::post('/subscriptions', 'store');
        Route::get('/subscriptions/{subscription}', 'show');
        Route::put('/subscriptions/{subscription}', 'update');
        Route::delete('/subscriptions/{subscription}', 'destroy');
    });
});



// Cart Controller Group
Route::middleware('auth:sanctum')->group(function () {
    Route::controller(CartController::class)->prefix('cart')->group(function () {
        Route::get('/', 'index');
        Route::delete('/clear', 'clear');
    });

    // CartItem Controller Group
    Route::controller(CartItemController::class)->prefix('cart-items')->group(function () {
        Route::post('/', 'store');
        Route::put('/{id}', 'update');
        Route::delete('/{cartItem}', 'destroy');
    });
});



//Order Product Controller
Route::middleware('auth:sanctum')
    ->controller(OrderController::class)
    ->prefix('orders')
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/{order}', 'show');
        Route::put('/{order}', 'update');
        Route::delete('/{order}', 'destroy');
    });

//payment:
Route::prefix('payments')->group(function () {
    Route::post('/initiate', [PaymentController::class, 'initiatePayment']);
    Route::any('/callback', [PaymentController::class, 'callback']);
});



//Offer Controller:
Route::prefix('offers')->group(function () {
    // 📌 Controller Group
    Route::controller(OfferController::class)->group(function () {

        Route::get('/', 'index');

        Route::get('{offer}', 'show');

        // 🔒 عمليات CRUD الخاصة بالأدمن فقط
        Route::middleware(['auth:sanctum'])->group(function () {
            Route::post('/', 'store');
            Route::post('{offer}', 'update');
            Route::delete('{offer}', 'destroy');
        });
    });
});



//WishlistController
Route::middleware('auth:sanctum')->prefix('wishlists')->controller(WishlistController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'store');
    Route::delete('/{id}', 'destroy');
});



Route::get('/check-time', function () {
    return [
        'server_now' => now()->toDateTimeString(),
        'timezone' => config('app.timezone'),
        'php_timezone' => date_default_timezone_get()
    ];
});



//notification route fcm
Route::middleware('auth:sanctum')->prefix('notifications')->controller(NotificationController::class)->group(function () {
    Route::post('/save-token', 'saveToken');
    Route::post('/send', 'sendNotification');
    Route::get('/my', 'myNotifications');
    Route::post('/{id}/read', 'markAsRead');
    Route::post('/read-all', 'markAllAsRead');
});


//Rating
Route::middleware('auth:sanctum')->post('/rate', [RatingController::class, 'store']);


//SearchController
Route::get('search', [SearchController::class, 'global']);

//AboutUsController
Route::controller(AboutUsController::class)->group(function () {
    Route::middleware('auth:sanctum')->put('about-us', 'update');
    Route::get('about-us', 'show');
});


//VisionController
Route::controller(VisionController::class)->group(function () {
    Route::middleware('auth:sanctum')->post('visions', 'update');
    Route::get('visions', 'show');
});

//MessageController
Route::controller(MessageController::class)->group(function () {
    Route::middleware('auth:sanctum')->post('messages', 'update');
    Route::get('messages', 'show');
});

Route::apiResource('moments', MomentController::class)->only(['index', 'store', 'destroy']);



Route::controller(MeetupController::class)->group(function () {
    Route::get('/meetups', 'index');
    Route::get('/meetups/available', 'available');
    Route::get('/{meetup}/related', 'related');
    Route::get('/meetups/{id}', 'show');

    //meetups
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/meetups', 'store');
        Route::post('/updatemeetups/{id}', 'update');
        Route::delete('/meetups/{id}', 'destroy');
    });
});

// Booking
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/meetups/{meetup}/bookings', [BookingController::class, 'store']);
    // عرض الحجوزات (admin = الكل / user = الخاصة به)
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy']);
    Route::get('/my-bookings', [BookingController::class, 'myMeetupBookings']);
    Route::post('/approvebookings/{id}', [BookingController::class, 'approve']);
});
