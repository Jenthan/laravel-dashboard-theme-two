<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\Core\LeadController;
use App\Http\Controllers\Api\VendorController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\BusinessController;
use App\Http\Controllers\Api\HomeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('v1')->group(function (){

    //Public routes
    Route::controller(App\Http\Controllers\Api\HomeController::class)->group(function () {
      //  Route::get('/dropdowncitylist', 'citydetails');
        Route::get('/dropdowncitylist/product', 'citydetailsProduct');


    });


    //Customer routes start
    Route::prefix('customer')->namespace('App\Http\Controllers\Api')->group(function () {
        // Customer public route
        Route::controller(CustomerController::class)->group(function () {
            Route::post('register', 'register');
            Route::post('token', 'token');

        });



        // Customer protected routes
        Route::group(['middleware' => ['auth:sanctum']], function () {
            Route::controller(CustomerController::class)->group(function () {
                Route::post('logout', 'logout'); //Logout

            });
        });

    });
    //End


    //Vendor routes start
    Route::prefix('vendor')->namespace('App\Http\Controllers\Api')->group(function () {
        // Vendor public route
        Route::controller(VendorController::class)->group(function () {
            Route::post('register', 'register');
            Route::post('token', 'token');


        });



        // Vendor protected routes
        Route::group(['middleware' => ['auth:sanctum']], function () {
            Route::controller(VendorController::class)->group(function () {
                Route::post('logout', 'logout');


            });


        });

    });
    //End

});
