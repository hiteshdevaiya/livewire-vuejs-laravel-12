<?php

use App\Livewire\Admin\Auth\ForgotPassword;
use App\Livewire\Admin\Auth\Login;
use App\Livewire\Admin\Auth\ResetPassword;
use App\Livewire\Admin\Dashboard\Dashboard;
use App\Livewire\Admin\Profile\ChangePassword;
use App\Livewire\Admin\Profile\EditProfile;
use App\Livewire\Admin\Profile\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/admin', '/admin/login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', Login::class)->name('login');
        Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
        Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::get('/profile', Profile::class)->name('profile');
        Route::get('/profile/edit', EditProfile::class)->name('profile.edit');
        Route::get('/profile/change-password', ChangePassword::class)->name('profile.change-password');
        Route::get('/dashboard', Dashboard::class)->name('dashboard');

        Route::prefix('user')->name('user.')->group(function () {
            Route::get('/', \App\Livewire\Admin\User\Index::class)->name('index');
            Route::get('create', \App\Livewire\Admin\User\Create::class)->name('create');
            Route::get('edit/{user}', \App\Livewire\Admin\User\Edit::class)->name('edit');
            Route::get('edit/address/{address}', \App\Livewire\Admin\User\EditAddress::class)->name('address.edit');
            Route::get('view/{user}', \App\Livewire\Admin\User\Show::class)->name('show');
        });

        Route::prefix('app-setting')->name('app-setting.')->group(function () {
            Route::get('/', \App\Livewire\Admin\AppSetting\Index::class)->name('index');
        });

        Route::prefix('app-variable')->name('app-variable.')->group(function () {
            Route::get('/', \App\Livewire\Admin\AppVariable\Index::class)->name('index');
        });

        Route::prefix('app-menu')->name('app-menu.')->group(function () {
            Route::get('/', \App\Livewire\Admin\AppMenu\Index::class)->name('index');
            Route::get('edit/{page}', \App\Livewire\Admin\AppMenu\Edit::class)->name('edit');
        });

        Route::prefix('banner')->name('banner.')->group(function () {
            Route::get('/', \App\Livewire\Admin\Banner\Index::class)->name('index');
            Route::get('/create', \App\Livewire\Admin\Banner\Create::class)->name('create');
            Route::get('/edit/{banner}', \App\Livewire\Admin\Banner\Edit::class)->name('edit');
        });
    });

    Route::post('logout', function () {
        Auth::guard('admin')->logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('admin.login');
    })->name('logout');
});
