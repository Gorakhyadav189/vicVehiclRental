<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;

use App\Models\Vehicle;

use App\Http\Controllers\authController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeWebhookController;

use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\RefundController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\MaintenanceController;
// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\VehicleCategoryController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', function (Request $request) {

    $query = Vehicle::where('status', 'available');


    /*
    |--------------------------------------------------------------------------
    | Vehicle Type Filter
    |--------------------------------------------------------------------------
    */

    if ($request->filled('type')) {

        $query->where(
            'vehicle_type',
            $request->type
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Get Vehicles
    |--------------------------------------------------------------------------
    */

    $cars = $query
        ->latest()
        ->get();


    return view(
        'home',
        compact('cars')
    );

})->name('home');


/*
|--------------------------------------------------------------------------
| Authentication Pages
|--------------------------------------------------------------------------
*/


Route::get('/login', function () {

    return view('auth.login');

})->name('login');


Route::get('/register', function () {

    return view('auth.register');

})->name('register');


/*
|--------------------------------------------------------------------------
| Static Pages
|--------------------------------------------------------------------------
*/


Route::get('/about', function () {

    return view('about');

});


Route::get('/contact', function () {

    return view('contact');

});


Route::get('/services', function () {

    return view('services');

});


Route::get('/blog', function () {

    return view('blog');

});


/*
|--------------------------------------------------------------------------
| Authentication Actions
|--------------------------------------------------------------------------
*/


Route::post('/login', [
    authController::class,
    'login'
]);


Route::post('/register', [
    authController::class,
    'register'
]);

Route::get(
    '/forgot-password',
    [authController::class, 'showForgotPasswordForm']
)->middleware('guest')->name('password.request');

Route::post(
    '/forgot-password',
    [authController::class, 'sendPasswordResetLink']
)->middleware('guest')->name('password.email');

Route::get(
    '/reset-password/{token}',
    [authController::class, 'showResetPasswordForm']
)->middleware('guest')->name('password.reset');

Route::post(
    '/reset-password',
    [authController::class, 'resetPassword']
)->middleware('guest')->name('password.update');

Route::get(
    '/email/verify',
    [authController::class, 'verificationNotice']
)->middleware('auth')->name('verification.notice');

Route::get(
    '/email/verify/{id}/{hash}',
    [authController::class, 'verifyEmail']
)->middleware(['auth', 'signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::post(
    '/email/verification-notification',
    [authController::class, 'resendVerification']
)->middleware(['auth', 'throttle:6,1'])
    ->name('verification.send');

Route::post(
    '/stripe/webhook',
    [StripeWebhookController::class, 'handle']
)->name('stripe.webhook');


/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| Cars
|--------------------------------------------------------------------------
*/


Route::get(
    '/cars',
    [CarController::class, 'index']
)->name('cars.index');

Route::get(
    '/cars/{id}/unavailable-dates',
    [CarController::class, 'unavailableDates']
)->name('cars.unavailable-dates');

Route::get(
    '/cars/{id}',
    [CarController::class, 'show']
)->name('cars.show');


/*
|--------------------------------------------------------------------------
| Customer Booking Routes
|--------------------------------------------------------------------------
|
| All routes inside this group require authentication.
|
*/


Route::middleware('auth')->group(function () {

    Route::get(
        '/profile/{id}',
        [ProfileController::class, 'index']
    )->name('profile');

    Route::put(
        '/profile/{id}',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::post(
        '/cars/{vehicle}/reviews',
        [ReviewController::class, 'store']
    )->name('reviews.store');

    Route::middleware('verified')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Create Booking
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/bookings/store',
        [BookingController::class, 'store']
    )->name('booking.store');


    /*
    |--------------------------------------------------------------------------
    | Booking Summary
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/bookings/{booking}/summary',
        [BookingController::class, 'summary']
    )->name('booking.summary');

    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])
        ->name('booking.cancel');
    /*
    |--------------------------------------------------------------------------
    | Rental History
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/rental-history',
        [BookingController::class, 'history']
    )->name('rental.history');

    Route::get(
        '/payment-history',
        [BookingController::class, 'paymentHistory']
    )->name('payment.history');
    /*
    |--------------------------------------------------------------------------
    | Payment Checkout
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/bookings/{booking}/payment',
        [PaymentController::class, 'checkout']
    )->name('payment.checkout');


    /*
    |--------------------------------------------------------------------------
    | Payment Success
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/payment/success',
        [PaymentController::class, 'success']
    )->name('payment.success');


    /*
    |--------------------------------------------------------------------------
    | Payment Cancel
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/payment/cancel',
        [PaymentController::class, 'cancel']
    )->name('payment.cancel');

    Route::get(
        '/invoice/{booking}',
        [InvoiceController::class, 'show']
    )->name('invoice.show');

    Route::post(
        '/booking/{booking}/refund',
        [RefundController::class, 'refund']
    )->name('booking.refund');

    });

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', function (Request $request) {

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');

    })->name('logout');

});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Admin Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/',
            [DashboardController::class, 'index']
        )->name('admin.dashboard');


        /*
        |--------------------------------------------------------------------------
        | Customers
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/customers',
            [CustomerController::class, 'index']
        )->name('admin.customers.index');


        Route::get(
            '/customers/{id}',
            [CustomerController::class, 'show']
        )->name('admin.customers.show');


        Route::delete(
            '/customers/{id}',
            [CustomerController::class, 'destroy']
        )->name('admin.customers.destroy');


        /*
        |--------------------------------------------------------------------------
        | Vehicles
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'vehicles',
            VehicleController::class
        )->names('admin.vehicles');


        /*
        |--------------------------------------------------------------------------
        | Vehicle Categories
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'categories',
            VehicleCategoryController::class
        )->names('admin.categories');

        Route::resource(
            'coupons',
            CouponController::class
        )->except('show')->names('admin.coupons');

        Route::get(
            '/reviews',
            [AdminReviewController::class, 'index']
        )->name('admin.reviews.index');

        Route::patch(
            '/reviews/{review}/approve',
            [AdminReviewController::class, 'approve']
        )->name('admin.reviews.approve');

        Route::delete(
            '/reviews/{review}',
            [AdminReviewController::class, 'destroy']
        )->name('admin.reviews.destroy');


        /*
        |--------------------------------------------------------------------------
        | Admin Bookings
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'bookings',
            AdminBookingController::class
        )->names('admin.bookings');



        /*
|--------------------------------------------------------------------------
| Payments
|--------------------------------------------------------------------------
*/

        Route::get(
            '/payments',
            [AdminPaymentController::class, 'index']
        )->name('admin.payments.index');

        Route::get(
            '/payments/{booking}',
            [AdminPaymentController::class, 'show']
        )->name('admin.payments.show');


        Route::get(
            '/reports',
            [ReportController::class, 'index']
        )->name('admin.reports.index');


        Route::resource(
            'maintenances',
            MaintenanceController::class
        )->names('admin.maintenances');

    });
