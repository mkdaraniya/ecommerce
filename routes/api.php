<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\{
    AuthController,
    ProductController,
    CategoryController,
    BrandController,
    CartController,
    CheckoutController,
    OrderController,
    AddressController,
    VendorController,
    ReviewController,
    CouponController,
    CurrencyController,
    SearchController,
    WishlistController,
    NotificationController,
    HomeController,
    CmsPageController,
    SettingController,
};

/*
|--------------------------------------------------------------------------
| API V1 Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('auth/reset-password', [AuthController::class, 'resetPassword']);

    Route::get('home', [HomeController::class, 'data']);
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/featured', [ProductController::class, 'featured']);
    Route::get('products/best-sellers', [ProductController::class, 'bestSellers']);
    Route::get('products/new-arrivals', [ProductController::class, 'newArrivals']);
    Route::get('products/{id}', [ProductController::class, 'show']);
    Route::get('products/{id}/related', [ProductController::class, 'related']);

    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{id}', [CategoryController::class, 'show']);
    Route::get('categories/{id}/products', [CategoryController::class, 'products']);

    Route::get('brands', [BrandController::class, 'index']);
    Route::get('brands/{id}', [BrandController::class, 'show']);

    Route::get('vendors', [VendorController::class, 'index']);
    Route::get('vendors/{id}', [VendorController::class, 'show']);
    Route::get('vendors/{id}/products', [VendorController::class, 'products']);

    Route::get('search', [SearchController::class, 'index']);
    Route::get('currencies', [CurrencyController::class, 'index']);
    Route::post('currencies/set', [CurrencyController::class, 'set']);

    Route::post('coupons/validate', [CouponController::class, 'validateCoupon']);

    Route::get('cms/{slug}', [CmsPageController::class, 'show']);
    Route::get('settings/public', [SettingController::class, 'publicSettings']);

    // Authenticated routes
    Route::middleware('auth:api')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::post('auth/refresh', [AuthController::class, 'refreshToken']);
        Route::get('auth/user', [AuthController::class, 'user']);

        Route::get('cart', [CartController::class, 'index']);
        Route::post('cart/add', [CartController::class, 'add']);
        Route::put('cart/{id}', [CartController::class, 'update']);
        Route::delete('cart/{id}', [CartController::class, 'remove']);
        Route::delete('cart', [CartController::class, 'clear']);
        Route::post('cart/coupon', [CartController::class, 'applyCoupon']);
        Route::delete('cart/coupon', [CartController::class, 'removeCoupon']);

        Route::post('checkout', [CheckoutController::class, 'process']);
        Route::get('checkout/success/{orderId}', [CheckoutController::class, 'success']);

        Route::get('orders', [OrderController::class, 'index']);
        Route::get('orders/{id}', [OrderController::class, 'show']);
        Route::post('orders/{id}/cancel', [OrderController::class, 'cancel']);
        Route::get('orders/{id}/track', [OrderController::class, 'track']);

        Route::get('addresses', [AddressController::class, 'index']);
        Route::post('addresses', [AddressController::class, 'store']);
        Route::get('addresses/{id}', [AddressController::class, 'show']);
        Route::put('addresses/{id}', [AddressController::class, 'update']);
        Route::delete('addresses/{id}', [AddressController::class, 'destroy']);
        Route::post('addresses/{id}/default', [AddressController::class, 'setDefault']);

        Route::get('wishlist', [WishlistController::class, 'index']);
        Route::post('wishlist/{productId}', [WishlistController::class, 'toggle']);

        Route::get('notifications', [NotificationController::class, 'index']);
        Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    });

    // Product reviews
    Route::get('products/{productId}/reviews', [ReviewController::class, 'index']);
    Route::middleware('auth:api')->group(function () {
        Route::post('products/{productId}/reviews', [ReviewController::class, 'store']);
        Route::post('reviews/{id}/helpful', [ReviewController::class, 'helpful']);
    });
});
