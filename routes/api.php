<?php

use App\Http\Controllers\Api\Address\AddressController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\ProfileController;
use App\Http\Controllers\Api\Bank\BankController;
use App\Http\Controllers\Api\Home\HomeController;
use App\Http\Controllers\Api\InitController;
use App\Http\Controllers\Api\Nafath\NafathController;
use App\Http\Controllers\Api\Notification\NotificationController;
use App\Http\Controllers\Api\Order\OrderController;
use App\Http\Controllers\Api\PaymentRequest\PaymentRequestController;
use App\Http\Controllers\Api\Product\DealController;
use App\Http\Controllers\Api\Product\ProductController;
use App\Http\Controllers\Api\WebHookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::any('nafath/webhook', [WebHookController::class, 'nafath'])->name('api.nafath.webhook');

Route::any('edfpay/3ds-callback', [WebHookController::class, 'edfpay3ds'])->name('edfpay.3ds.webhook')->withoutMiddleware(['verifyCsrfToken']);
Route::post('edfpay/webhook', [WebHookController::class, 'edfpay'])->name('edfpay.webhook')->withoutMiddleware(['verifyCsrfToken']);

Route::middleware(['key.check'])->group(function () {
    Route::get('init/{app_version}/{app_type}', InitController::class);

    Route::get('cms/{slug}', [LoginController::class, 'cms']);
    Route::post('send/mobile/otp/login', [LoginController::class, 'sendMobileOtp']);
    Route::post('verify/mobile/otp/login', [LoginController::class, 'verifyMobileOtp']);

    Route::middleware(['auth:user', 'jwt.auth'])->group(function () {

        Route::get('home', [HomeController::class, 'home']);
        Route::get('me', [ProfileController::class, 'me']);
        Route::post('update', [ProfileController::class, 'update']);
        Route::post('send/mobile/otp/profile', [ProfileController::class, 'sendMobileOtp']);
        Route::post('verify/mobile/otp/profile', [ProfileController::class, 'verifyMobileOtp']);
        Route::get('change/language', [ProfileController::class, 'changeLanguage']);
        Route::post('delete/account', [ProfileController::class, 'deleteAccount']);
        Route::get('logout', [LoginController::class, 'logout']);

        Route::prefix('notifications')->group(function () {
            Route::get('', [NotificationController::class, 'index']);
            Route::get('count', [NotificationController::class, 'count']);
            Route::get('clear-all', [NotificationController::class, 'clearAll']);
            Route::get('clear', [NotificationController::class, 'clear']);
            Route::get('read-all', [NotificationController::class, 'readAll']);
            Route::get('read', [NotificationController::class, 'read']);
        });

        Route::prefix('address')->group(function () {
            Route::get('', [AddressController::class, 'index']);
            Route::post('create', [AddressController::class, 'store']);
            Route::post('update', [AddressController::class, 'update']);
            Route::delete('delete/{id}', [AddressController::class, 'delete']);
            Route::get('default/{id}', [AddressController::class, 'default']);
        });
    });
});
