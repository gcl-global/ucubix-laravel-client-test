<?php

use App\Http\Controllers\UcubixController;
use Illuminate\Support\Facades\Route;

Route::get('/organisation', [UcubixController::class, 'organisation']);
Route::get('/products', [UcubixController::class, 'products']);
Route::get('/product', [UcubixController::class, 'product']);
Route::get('/product-photos', [UcubixController::class, 'productPhotos']);
Route::get('/product-screenshots', [UcubixController::class, 'productScreenshots']);
Route::get('/product-categories', [UcubixController::class, 'productCategories']);
Route::get('/product-publishers', [UcubixController::class, 'productPublishers']);
Route::get('/product-platforms', [UcubixController::class, 'productPlatforms']);
Route::get('/product-franchises', [UcubixController::class, 'productFranchises']);
Route::get('/product-developers', [UcubixController::class, 'productDevelopers']);
Route::get('/orders', [UcubixController::class, 'orders']);
Route::get('/order', [UcubixController::class, 'order']);
Route::get('/order-items', [UcubixController::class, 'orderItems']);
Route::post('/create-order', [UcubixController::class, 'createOrder']);
Route::post('/update-order', [UcubixController::class, 'updateOrder']);
Route::post('/cancel-order', [UcubixController::class, 'cancelOrder']);
Route::get('/license-key', [UcubixController::class, 'licenseKey']);
Route::post('/bulk-license-keys', [UcubixController::class, 'bulkLicenseKeys']);
Route::get('/categories', [UcubixController::class, 'categories']);
Route::get('/publishers', [UcubixController::class, 'publishers']);
Route::get('/platforms', [UcubixController::class, 'platforms']);
Route::get('/developers', [UcubixController::class, 'developers']);
Route::get('/franchises', [UcubixController::class, 'franchises']);

// Rate Limit Testing
Route::post('/rate-limit/burst', [UcubixController::class, 'burstTest']);
