<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\LandingPageController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])->name('login.store');
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');

    Route::get('/', [LandingPageController::class, 'index'])->name('landing-page.index');
    Route::get('/section/{section}', [LandingPageController::class, 'edit'])->name('landing-page.edit');
    Route::put('/section/{section}', [LandingPageController::class, 'update'])->name('landing-page.update');
});
