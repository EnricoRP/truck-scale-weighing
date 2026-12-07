<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HostController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/check_login', function () {
    return strval(Auth::check());
})->name('check_login');

Route::middleware(['auth'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/home', [HomeController::class, 'index'])->name('home.2');
    Route::get('/activity', [ActivityController::class, 'index'])->name('home.activity');

    // User Management & Password
    Route::prefix('user')->group(function () {
        Route::middleware(['role:1'])->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('user');
            Route::get('/create/{id?}', [UserController::class, 'create'])->name('user.create');
            Route::post('/store', [UserController::class, 'store'])->name('user.store');
            Route::post('/delete', [UserController::class, 'destroy'])->name('user.delete');
        });
        Route::get('/change-password', [UserController::class, 'changePassword'])->name('user.changePassword');
        Route::post('/change-password', [UserController::class, 'changePasswordSave'])->name('user.changePasswordSave');
        Route::post('/reset-password', [UserController::class, 'resetPassword'])->name('user.resetPassword')->middleware('role:1');
    });

    // Master Material (Superadmin & Admin)
    Route::prefix('material')->middleware(['role:1,2'])->group(function () {
        Route::get('/', [MaterialController::class, 'index'])->name('material');
        Route::get('/create/{id?}', [MaterialController::class, 'create'])->name('material.create');
        Route::post('/store', [MaterialController::class, 'store'])->name('material.store');
        Route::get('/show/{id}', [MaterialController::class, 'show'])->name('material.show');
        Route::post('/delete', [MaterialController::class, 'destroy'])->name('material.delete');
        Route::post('/find-category', [MaterialController::class, 'findCategory'])->name('material.findCategory');
        Route::post('/find-type', [MaterialController::class, 'findType'])->name('material.findType');
    });

    // Master Company (Superadmin & Admin)
    Route::prefix('company')->middleware(['role:1,2'])->group(function () {
        Route::get('/', [CompanyController::class, 'index'])->name('company');
        Route::get('/create/{id?}', [CompanyController::class, 'create'])->name('company.create');
        Route::post('/store', [CompanyController::class, 'store'])->name('company.store');
        Route::get('/show/{id}', [CompanyController::class, 'show'])->name('company.show');
        Route::post('/delete', [CompanyController::class, 'destroy'])->name('company.delete');
        Route::post('/find-company-city', [CompanyController::class, 'findCompanyCity'])->name('company.findCompanyCity');
        Route::post('/find-company-country', [CompanyController::class, 'findCompanyCountry'])->name('company.findCompanyCountry');
    });

    // PLC Host Settings (Superadmin Only)
    Route::prefix('host')->middleware(['role:1'])->group(function () {
        Route::get('/', [HostController::class, 'index'])->name('host');
        Route::post('/', [HostController::class, 'store'])->name('host.store');
        Route::post('/service-action', [HostController::class, 'serviceAction'])->name('host.serviceAction');
    });
});
