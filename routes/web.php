<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\ReportController;

use App\Models\Vehicle;
use App\Models\Booking;

use App\Http\Controllers\authController;
use App\Http\Controllers\Carcontroller;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\RefundController;
use App\Http\Controllers\Admin\MaintenanceController;
// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\VehicleCategoryController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;

use App\Mail\TestMail;
use App\Mail\BookingConfirmationMail;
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


/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/


Route::get(
    '/profile/{id}',
    [ProfileController::class, 'index']
)->name('profile');


Route::put(
    '/profile/{id}',
    [ProfileController::class, 'update']
)->name('profile.update');


/*
|--------------------------------------------------------------------------
| Cars
|--------------------------------------------------------------------------
*/


Route::get(
    '/cars',
    [Carcontroller::class, 'index']
)->name('cars.index');


Route::get(
    '/cars/{id}',
    [Carcontroller::class, 'show']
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

    Route::middleware('auth')->group(function () {

        Route::get(
            '/payment-history',
            [BookingController::class, 'paymentHistory']
        )->name('payment.history');

    });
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

    Route::middleware('auth')->group(function () {

        Route::get(
            '/invoice/{booking}',
            [InvoiceController::class, 'show']
        )->name('invoice.show');

    });

    Route::middleware('auth')->group(function () {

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

/*
|--------------------------------------------------------------------------
| Test Mail
|--------------------------------------------------------------------------
*/

Route::get('/test-mail', function () {

    Mail::to('gorakhyadav103@gmail.com')
        ->send(new TestMail());

    return 'Test email sent successfully!';

});


/*
|--------------------------------------------------------------------------
| Test Booking Mail
|--------------------------------------------------------------------------
*/

Route::get('/test-booking-mail', function () {

    $booking = Booking::with([
        'customer',
        'vehicle'
    ])->first();


    if (!$booking) {

        return 'No booking found in database.';

    }


    Mail::to($booking->customer->email)
        ->send(
            new BookingConfirmationMail($booking)
        );


    return 'Booking confirmation email sent!';

});