<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\PurchaseController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('force.json')->group(function () {
    // Public routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Public product listing
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        // Creator routes
        Route::middleware('creator')->group(function () {
            Route::get('/my-products', [ProductController::class, 'myProducts']);
            Route::post('/products', [ProductController::class, 'store']);
            Route::put('/products/{product}', [ProductController::class, 'update']);
            Route::delete('/products/{product}', [ProductController::class, 'destroy']);
        });

        // Customer routes
        Route::middleware('customer')->group(function () {
            Route::post('/products/{product}/checkout', [PurchaseController::class, 'checkout']);
            Route::get('/library', [PurchaseController::class, 'library']);
            Route::get('/products/{product}/download', [PurchaseController::class, 'download']);
        });
    });
});

// Signed URL route for file serving
Route::get('/download/{product}/{file}', [PurchaseController::class, 'serveFile'])
    ->middleware('auth:sanctum')
    ->name('download.file');
