<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HostController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScaleCommunicationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WeighingAdjustmentController;
use App\Http\Controllers\WeighingTransactionController;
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

    // Weighing Transactions & Scale Communication (Semua Level)
    Route::prefix('weighing')->group(function () {
        Route::get('/', [WeighingTransactionController::class, 'index'])->name('weighing');
        Route::get('/2', [WeighingTransactionController::class, 'indexTwo'])->name('weighing.2');
        Route::post('/store', [WeighingTransactionController::class, 'store'])->name('weighing.store');
        Route::post('/show', [WeighingTransactionController::class, 'show'])->name('weighing.show');
        Route::post('/show-by-trucknum', [WeighingTransactionController::class, 'showByTruckNum'])->name('weighing.showByTruckNum');
        Route::post('/check-by-trucknum', [WeighingTransactionController::class, 'checkByTruckNum'])->name('weighing.checkByTruckNum');
        Route::post('/destroy', [WeighingAdjustmentController::class, 'destroy'])->name('weighing.destroy');
        Route::post('/find-company', [WeighingTransactionController::class, 'findCompany'])->name('weighing.findCompany');
        Route::post('/find-material', [WeighingTransactionController::class, 'findMaterial'])->name('weighing.findMaterial');
        Route::get('/get-not-complete', [WeighingTransactionController::class, 'getNotComplete'])->name('weighing.getNotComplete');
        Route::post('/get-weight', [ScaleCommunicationController::class, 'getWeight'])->name('weighing.getWeight');
        Route::match(['get', 'post'], '/edit-list', [WeighingAdjustmentController::class, 'editList'])->name('weighing.editList');
        Route::get('/create', [WeighingTransactionController::class, 'create'])->name('weighing.create');
        Route::post('/createstore', [WeighingTransactionController::class, 'createStore'])->name('weighing.createStore');
        Route::match(['get', 'post'], '/edit/{transactionId?}', [WeighingAdjustmentController::class, 'edit'])->name('weighing.edit');
        Route::post('/edit-store', [WeighingAdjustmentController::class, 'editStore'])->name('weighing.editStore');
        Route::post('/edit-cancel-weighing-2', [WeighingAdjustmentController::class, 'editCancelWeighing2'])->name('weighing.editCancelWeighing2');
        Route::get('/get-weighing-data', [WeighingTransactionController::class, 'getWeighingData'])->name('weighing.getWeighingData');
    });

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

    // Receipt Printing (Semua Level)
    Route::post('/print', [ReportController::class, 'printReceipt'])->name('report.print');

    // Reports & Excel Exports (Superadmin & Admin)
    Route::middleware(['role:1,2'])->group(function () {
        Route::get('/report-daily', [ReportController::class, 'daily'])->name('report.daily');
        Route::post('/export-excel', [ReportController::class, 'exportExcel'])->name('report.exportExcel');

        Route::get('/report-truckscale-kiriko', [ReportController::class, 'truckScaleKiriko'])->name('report.truckScaleKiriko');
        Route::post('/export-excel-ts-kiriko', [ReportController::class, 'exportTruckScaleKiriko'])->name('report.exportTruckScaleKiriko');

        Route::prefix('report-weighing-1')->group(function () {
            Route::get('/', [ReportController::class, 'weighingOne'])->name('report.weighing1');
            Route::get('/refresh', [ReportController::class, 'weighingOneRefresh'])->name('report.weighing1refresh');
            Route::post('/edit', [ReportController::class, 'weighingOneEdit'])->name('report.weighing1edit');
            Route::post('/store', [ReportController::class, 'weighingOneStore'])->name('report.weighing1store');
        });

        Route::match(['get', 'post'], '/report-per-company', [ReportController::class, 'perCompany'])->name('report.percompany');
        Route::match(['get', 'post'], '/report-per-material', [ReportController::class, 'perMaterial'])->name('report.permaterial');
        Route::match(['get', 'post'], '/report-edit-transaction', [ReportController::class, 'editTransaction'])->name('report.editTransaction');

        Route::prefix('report-history-edit')->group(function () {
            Route::get('/', [ReportController::class, 'historyEdit'])->name('report.historyEdit');
            Route::post('/get-data-history', [ReportController::class, 'getDataHistory'])->name('report.getDataHistory');
        });
    });
});
