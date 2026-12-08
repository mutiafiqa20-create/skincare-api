<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\SkincareProductController;

Route::apiResource('brands', BrandController::class);

Route::apiResource(
    'skincare-products',
    SkincareProductController::class
);