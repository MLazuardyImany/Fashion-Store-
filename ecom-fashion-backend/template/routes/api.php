<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\v1\{AuthController,ProductController,CartController,AddressController,CheckoutController,OrderController,AdminProductController,AdminOrderController};

Route::prefix('v1')->group(function(){
    // Auth
    Route::post('auth/register',[AuthController::class,'register']);
    Route::post('auth/login',[AuthController::class,'login']);
    Route::post('auth/logout',[AuthController::class,'logout'])->middleware('auth:sanctum');
    Route::get('me',[AuthController::class,'me'])->middleware('auth:sanctum');

    // Catalog
    Route::get('categories',[ProductController::class,'categories']);
    Route::get('products',[ProductController::class,'index']);
    Route::get('products/{slug}',[ProductController::class,'show']);

    // Protected
    Route::middleware('auth:sanctum')->group(function(){
        // Cart
        Route::get('cart',[CartController::class,'show']);
        Route::post('cart',[CartController::class,'store']);
        Route::patch('cart/{item}',[CartController::class,'update']);
        Route::delete('cart/{item}',[CartController::class,'destroy']);

        // Address
        Route::apiResource('addresses', AddressController::class)->except(['show']);

        // Orders & Checkout
        Route::post('checkout',[CheckoutController::class,'checkout']);
        Route::get('orders',[OrderController::class,'index']);
        Route::get('orders/{code}',[OrderController::class,'show']);
    });

    // Webhook payment
    Route::post('payments/webhook',[CheckoutController::class,'webhook']);

    // Admin
    Route::middleware(['auth:sanctum','role:admin'])->group(function(){
        Route::apiResource('admin/products', AdminProductController::class);
        Route::post('admin/products/{product}/images',[AdminProductController::class,'uploadImage']);
        Route::apiResource('admin/orders', AdminOrderController::class)->only(['index','update','show']);
    });
});
