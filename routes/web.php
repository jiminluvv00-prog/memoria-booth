<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;

/*
|--------------------------------------------------------------------------
| TEST
|--------------------------------------------------------------------------
*/

Route::get('/tes', function () {
    return 'TES BERHASIL';
});

Route::get('/payment-test', function () {
    return 'PAYMENT TEST';
});

/*
|--------------------------------------------------------------------------
| PUBLIC WEBSITE
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index']);

Route::get(
    '/package/{id}',
    [PackageController::class, 'show']
);

Route::get(
    '/booking/create/{id}',
    [HomeController::class, 'bookingForm']
);

Route::post(
    '/booking/store',
    [HomeController::class, 'storeBooking']
);

Route::get(
    '/payment/upload/{booking_id}',
    [HomeController::class, 'paymentForm']
);

Route::post(
    '/payment/store',
    [HomeController::class, 'storePayment']
);

/*
|--------------------------------------------------------------------------
| LOGIN ADMIN
|--------------------------------------------------------------------------
*/

Route::get(
    '/login',
    [AuthController::class, 'showLogin']
)->name('login');

Route::post(
    '/login',
    [AuthController::class, 'login']
);

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get(
    '/dashboard',
    [DashboardController::class, 'index']
);

/*
|--------------------------------------------------------------------------
| PACKAGES
|--------------------------------------------------------------------------
*/

Route::get(
    '/packages',
    [PackageController::class, 'index']
);

Route::get(
    '/packages/create',
    [PackageController::class, 'create']
);

Route::post(
    '/packages',
    [PackageController::class, 'store']
);

Route::get(
    '/packages/{id}/edit',
    [PackageController::class, 'edit']
);

Route::put(
    '/packages/{id}',
    [PackageController::class, 'update']
);

Route::get(
    '/packages/{id}/delete',
    [PackageController::class, 'destroy']
);

/*
|--------------------------------------------------------------------------
| BOOKINGS
|--------------------------------------------------------------------------
*/

Route::get(
    '/bookings',
    [BookingController::class, 'index']
);

Route::get(
    '/bookings/{id}',
    [BookingController::class, 'show']
);

Route::put(
    '/bookings/{id}/status',
    [BookingController::class, 'updateStatus']
);



/*


/*
|--------------------------------------------------------------------------
| PAYMENTS
|--------------------------------------------------------------------------
*/

Route::get(
    '/data-payments',
    [PaymentController::class, 'index']
);

Route::get(
    '/data-payments/{id}/verify',
    [PaymentController::class, 'verify']
);

/*
|--------------------------------------------------------------------------
| REPORTS
|--------------------------------------------------------------------------
*/

Route::get('/reports', [ReportController::class, 'index']);
Route::get('/reports/pdf', [ReportController::class, 'exportPdf']);