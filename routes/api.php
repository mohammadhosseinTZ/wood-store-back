<?php

use App\Http\Controllers\AttributeController;
use App\Http\Controllers\AttributeOptionsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\PriceTypeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductPricesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Home page categories with parent and without parent
Route::get("/categories/featured", [CategoryController::class, "categoriesFeatured"]);

Route::post("/categories/related_products", [CategoryController::class, "categoriesRelatedProducts"]);
// باید قبل از apiResource ثبت شود تا با مسیر categories/{category} تداخل نکند
Route::get("/categories/list", [CategoryController::class, "list"]);
Route::apiResource("categories", CategoryController::class);

Route::apiResource("attributes", AttributeController::class);
Route::get("/attributes/{attribute}/options", [AttributeOptionsController::class, "index"]);
Route::post("/attributes/{attribute}/options", [AttributeOptionsController::class, "store"]);
Route::put("/attributes/{attributeOptions}/options", [AttributeOptionsController::class, "update"]);
Route::delete("/attributes/{attributeOptions}/options", [AttributeOptionsController::class, "destroy"]);

Route::apiResource("products", ProductController::class);

Route::apiResource("heroes", HeroController::class);

Route::apiResource("price_types", PriceTypeController::class);
Route::apiResource("product_price", ProductPricesController::class);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
