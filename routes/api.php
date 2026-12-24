<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AttributeController;
use App\Http\Controllers\AttributeOptionsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\PriceTypeController;
use App\Http\Controllers\ProductAttributeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\ProductPricesController;
use App\Http\Controllers\SiteInfoController;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get("/categories/featured", [CategoryController::class, "categoriesFeatured"]);

Route::post("/categories/bySlug", [CategoryController::class, "bySlug"]);

Route::get("/categories/list", [CategoryController::class, "list"]);
Route::get("/categories/parents", [CategoryController::class, "parents"]);
Route::get("/categories/menu", [CategoryController::class, "menu"]);
Route::apiResource("categories", CategoryController::class);

Route::get("/attributes/list", [AttributeController::class, "list"]);
Route::apiResource("attributes", AttributeController::class);
Route::get("/attributes/{attribute}/options", [AttributeOptionsController::class, "index"]);
Route::post("/attributes/{attribute}/options", [AttributeOptionsController::class, "store"]);
Route::put("/attributes/{attributeOptions}/options", [AttributeOptionsController::class, "update"]);
Route::delete("/attributes/{attributeOptions}/options", [AttributeOptionsController::class, "destroy"]);

Route::post("/products/byCategoryId/{category}", [ProductController::class, "productsByCategoryId"]);
Route::get("/products/tops", [ProductController::class, "tops"]);
Route::post("/products/bySlug", [ProductController::class, "bySlug"]);
Route::apiResource("products", ProductController::class);
Route::apiResource("productAttributes", ProductAttributeController::class);
Route::post('/products/{product}/images', [ProductImageController::class, 'store']);
Route::delete('/product-images/{productImage}', [ProductImageController::class, 'destroy']);

Route::apiResource("heroes", HeroController::class);

Route::apiResource("site_infos", SiteInfoController::class);

Route::get("/price_types/list", [PriceTypeController::class, "list"]);
Route::apiResource("price_types", PriceTypeController::class);
Route::apiResource("product_price", ProductPricesController::class);

Route::get("/articles/tops", [ArticleController::class, "tops"]);
Route::get("/articles", [ArticleController::class, "index"]);
Route::get("/articles/{article}", [ArticleController::class, "show"]);
Route::put("/articles/{article}", [ArticleController::class, "update"]);
Route::post("/articles", [ArticleController::class, "store"]);
Route::delete("/articles/{article}", [ArticleController::class, "delete"]);
Route::post('/articles/upload-image', [ArticleController::class, 'uploadImage']);


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
