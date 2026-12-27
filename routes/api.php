<?php

use App\Http\Controllers\AuthApiController;
use App\Http\Controllers\ProductsApiController;
use App\Http\Controllers\ProductsApiv2Controller;
use App\Http\Controllers\ProductsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

/// /api/v1/products

Route::prefix("v1")->group(function () {
    Route::prefix("products")->middleware("auth:sanctum")->controller(ProductsApiController::class)->group(function () {

        Route::get("/", "index")->name("index");
        Route::get("/{product}", "show")->name("show");

        Route::middleware("auth")->group(function () {
            Route::post("/", "store");
            Route::put("/{product}", "update");
            Route::delete("/{product}", "destroy");
        });
    });

    Route::prefix("auth")->controller(AuthApiController::class)->group(function () {
        Route::post("login", "login");

        Route::post("register", "register");

        Route::post("logout", "logout")->middleware("auth:sanctum");
    });

});

// Route::apiResource()

// Route::prefix("v2")->group(function () {
//     Route::prefix("products")->controller(ProductsApiv2Controller::class)->group(function () {

//         Route::get("/", "index")->name("index");
//     });
// });