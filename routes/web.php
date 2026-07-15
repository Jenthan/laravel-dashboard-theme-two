<?php

use App\Http\Controllers\Auth\ForgotPasswordController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|---------------------------------------------------------------------------
| Web Routes
|---------------------------------------------------------------------------
|
| Register web routes for the application here.
| Routes are loaded by the RouteServiceProvider and are assigned
| to the "web" middleware group.
|
*/
Auth::routes();
// Public route without auth middleware

/**
* Admin Dashboard routes.
*/
Route::get('/404-error', [App\Http\Controllers\HomeController::class, 'PermissionerrorPage'])->name('permissionerror');
Route::get('/live_account_request', [App\Http\Controllers\HomeController::class, 'testPage'])->name('live_account_request');
Route::get('/withdraw', [App\Http\Controllers\HomeController::class, 'withdrawPage'])->name('withdraw');
Route::get('/request_live_account', [App\Http\Controllers\HomeController::class, 'request_live_accountPage'])->name('request_live_account');
Route::get('/live_acc_detail', [App\Http\Controllers\HomeController::class, 'live_acc_detailPage'])->name('live_acc_detail');


Route::middleware(['auth:client'])->group(function () {
    Route::get('/client-dashboard', [App\Http\Controllers\Client\HomeController::class, 'index'])->name('client.dashboard');
    // Add other client-specific routes here
});

Route::prefix('/clients')->namespace('App\Http\Controllers\Client')->group(function () {

    Route::group(['middleware' => ['auth:client', 'activity']], function () {
        Route::get('/dashboard', 'HomeController@index')->name('client.dashboard');
        Route::get('/back', [App\Http\Controllers\HomeController::class, 'PermissionerrorPage'])->name('client.back');
        Route::get('/HomepageData', 'HomeController@getHomepageData')->name('backend.homepageData');

        // BackEnd Core Module
        Route::prefix('{moduleName}')->namespace('Core')->group(function () {
            Route::get('/{view}/{id?}/{mode?}/{fieldName?}/{orderBy?}', 'CoreController@init')->name('client.client');
            Route::post('/{view}/{id?}/{mode?}/{fieldName?}/{orderBy?}', 'CoreController@init')->name('client.client');
        });
    });


});

Route::prefix('/')->namespace('App\Http\Controllers\Backend')->group(function () {
    Route::group(['middleware' => ['web','auth.user.notification']], function () {
        Route::get('register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegisterForm'])->name('register.form');
        Route::get('not-found-error', [\App\Http\Controllers\Auth\RegisterController::class, 'shownotFoundError'])->name('not-found-error');
        Route::post('register-user', [\App\Http\Controllers\Auth\RegisterController::class, 'performRegistration'])->name('register');
        Route::get('otp/{token}', [\App\Http\Controllers\Auth\RegisterController::class, 'showOtpForm'])->name('otp.form');
        Route::get('otp-mail/{token}', [\App\Http\Controllers\Auth\RegisterController::class, 'showOtpMailForm'])->name('otp-mail.form');
        Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');
        Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post');
        Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
        Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');
       // Route::get('not-found-error', [\App\Http\Controllers\HomeController::class, 'NotFounderrorPage'])->name('notfounderror');
        Route::get('/request_live_account', [App\Http\Controllers\HomeController::class, 'request_live_accountPage'])->name('request_live_account');
    });

    Route::group(['middleware' => ['auth:admin', 'activity','auth.user.notification']], function () {
        Route::get('/', 'HomeController@index')->name('backend.home');
        Route::get('/HomepageData', 'HomeController@getHomepageData')->name('backend.homepageData');
        Route::get('/404-errors', 'HomeController@PermissionerrorPage')->name('backend.back');

        // Admin User Module Routes
        Route::prefix('/users')->namespace('Users')->group(function () {
            Route::resource('/deleted', 'SoftDeletedUserController', [
            'names' => [
            'index'   => 'backend.users.deleted',
            'show'    => 'backend.user.deleted.show',
            'update'  => 'backend.user.deleted.update',
            'destroy' => 'backend.user.deleted.destroy'
            ]
            ]);
        });

        // Configurations
        Route::prefix('/config')->namespace('SystemConfig')->group(function () {
            Route::get('/{type}/{subtype}', 'SystemConfigController@edit')->name('backend.config');
            Route::post('/{type}/{subtype}', 'SystemConfigController@update')->name('backend.config');
        });

        // BackEnd Core Module
        Route::prefix('{moduleName}')->namespace('Core')->middleware(['checkPermission'])->group(function () {
            Route::get('/{view}/{id?}/{mode?}/{fieldName?}/{orderBy?}', 'CoreController@init')->name('backend.backend');
            Route::post('/{view}/{id?}/{mode?}/{fieldName?}/{orderBy?}', 'CoreController@init')->name('backend.backend');
        });
    });


});



// CKFinder route
Route::get('/ckfinder/connector', '\CKSource\CKFinderBridge\Controller\CKFinderController@requestAction')->name('ckfinder_connector');
