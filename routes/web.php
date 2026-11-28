<?php

use App\Http\Controllers\PostsController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

// Route::resource("posts", PostsController::class);

// Route::get("/products", function () {
//   return view("home");
// });

// Route::view("/products/create", "product-create");

// Route::get("/products", [ProductsController::class, "index"]);
// Route::get("/products/create", [ProductsController::class, "create"]);

Route::prefix("products")->controller(ProductsController::class)->group(function () {
  Route::get("/", "index");
  Route::get("/create", "create");
  Route::get("/{product}", "show")->name("single_product");
  Route::get("/{product}/edit", "edit");
  Route::post("/", "store");
  Route::put("/{product}", "update");
  Route::delete("/{product}", "destroy");
});

Route::view("/about", "about")->name("about page");