<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductTypeController;
use App\Http\Controllers\ProductAPIController;
use App\Http\Controllers\ProductTypeAPIController;

Route::get('/', function () {
    return view('home');
});

Route::resource('products', ProductController::class);
Route::resource('product_types', ProductTypeController::class);

Route::apiResource('api/products', ProductAPIController::class);
Route::apiResource('api/product_types', ProductTypeAPIController::class);
