<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Public site — same URLs as the old static site, so ads and links keep working.
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/index.html', fn () => redirect('/', 301));
Route::get('/presets', [SiteController::class, 'presets'])->name('presets');
Route::get('/presets.html', [SiteController::class, 'presets']);

Route::post('/order', [OrderController::class, 'store'])->middleware('throttle:orders')->name('order.store');
Route::post('/order/{order}/pay', [OrderController::class, 'pay'])->middleware('throttle:orders')->name('order.pay');
Route::post('/booking', [BookingController::class, 'store'])->middleware('throttle:orders')->name('booking.store');
Route::get('/download/{order}', DownloadController::class)->middleware(['signed', 'throttle:20,1'])->name('download');

// Admin panel
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'show'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::get('orders/{order}/screenshot', [Admin\OrderController::class, 'screenshot'])->name('orders.screenshot');
        Route::post('orders/{order}/approve', [Admin\OrderController::class, 'approve'])->name('orders.approve');
        Route::post('orders/{order}/reject', [Admin\OrderController::class, 'reject'])->name('orders.reject');
        Route::post('orders/{order}/resend', [Admin\OrderController::class, 'resend'])->name('orders.resend');

        Route::get('enquiries', [Admin\EnquiryController::class, 'index'])->name('enquiries.index');
        Route::get('enquiries/{enquiry}', [Admin\EnquiryController::class, 'show'])->name('enquiries.show');
        Route::put('enquiries/{enquiry}', [Admin\EnquiryController::class, 'update'])->name('enquiries.update');

        Route::get('packages', [Admin\PackageController::class, 'index'])->name('packages.index');
        Route::get('packages/{package:slug}', [Admin\PackageController::class, 'edit'])->name('packages.edit');
        Route::put('packages/{package:slug}', [Admin\PackageController::class, 'update'])->name('packages.update');
        Route::post('packages/{package:slug}/files', [Admin\PackageController::class, 'files'])->name('packages.files');

        Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});
