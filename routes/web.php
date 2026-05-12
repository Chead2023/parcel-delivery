<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\DeliveryController as AdminDeliveryController;
use App\Http\Controllers\Admin\ParcelController as AdminParcelController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\ParcelController as CustomerParcelController;
use App\Http\Controllers\Customer\ReviewController as CustomerReviewController;
use App\Http\Controllers\Customer\TrackingController as CustomerTrackingController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Driver\DeliveryController as DriverDeliveryController;
use App\Http\Controllers\Driver\DriverDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/track/{tracking_number}', [TrackingController::class, 'show'])->name('track.parcel');
Route::get('/dashboard', DashboardRedirectController::class)->middleware('auth')->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');

    Route::get('/parcels', [AdminParcelController::class, 'index'])->name('parcels.index');

    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');

    Route::get('/deliveries', [AdminDeliveryController::class, 'index'])->name('deliveries.index');

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
});

// Customer Routes
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

    Route::get('/parcels', [CustomerParcelController::class, 'index'])->name('parcels.index');

    Route::get('/parcels/create', [CustomerParcelController::class, 'create'])->name('parcels.create');

    Route::get('/parcels/{id}', [CustomerParcelController::class, 'show'])->name('parcels.show');

    Route::get('/track', [CustomerTrackingController::class, 'index'])->name('track');

    Route::get('/reviews', [CustomerReviewController::class, 'index'])->name('reviews.index');
});

// Driver Routes
Route::middleware(['auth', 'role:driver'])->prefix('driver')->name('driver.')->group(function () {
    Route::get('/dashboard', [DriverDashboardController::class, 'index'])->name('dashboard');

    Route::get('/deliveries', [DriverDeliveryController::class, 'index'])->name('deliveries.index');

    Route::get('/deliveries/{id}', [DriverDeliveryController::class, 'show'])->name('deliveries.show');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
