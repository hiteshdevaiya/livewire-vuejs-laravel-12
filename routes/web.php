<?php

use App\Http\Controllers\Api\WebHookController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;


// Route::view('/', 'welcome');

Route::get('test', [HomeController::class, 'index']);

Route::get('/secure-file/{filename}', [HomeController::class, 'secureFile'])->name('secure.file');

Route::get('/{any}', function () {
    return view('frontend.app');
})->where('any', '^(?!admin).*$');
