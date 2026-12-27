<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\ProductsController;
use App\Http\Middleware\TestRedirect;
use App\Http\Middleware\TimeLogger;
use Illuminate\Support\Facades\Route;

// Route::resource("posts", PostsController::class);

// Route::get("/products", function () {
//   return view("home");
// });

// Route::view("/products/create", "product-create");

// Route::get("/products", [ProductsController::class, "index"]);
// Route::get("/products/create", [ProductsController::class, "create"]);

// Route::middleware(TestRedirect::class)->group(function () {

Route::prefix("products")->controller(ProductsController::class)->group(function () {

  Route::middleware(["auth", "log"])->group(function () {
    Route::get("/create", "create");
    Route::get("/{product}/edit", "edit");

    Route::post("/", "store");
    Route::put("/{product}", "update");
  });

  Route::delete("/{product}", "destroy");

  Route::get("/", "index")->middleware("throttle:5, 1");
  Route::get("/{product}", "show")->name("single_product");
});


Route::prefix("auth")->controller(AuthController::class)->group(function () {
  Route::get("login", "login_page")->name("login");
  Route::post("login", "login_action");

  Route::get("register", "register_page");
  Route::post("register", "register_action");

  Route::post("logout", "logout");
});

Route::view("/about", "about")->name("about page");
// });