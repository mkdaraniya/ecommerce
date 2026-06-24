<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\{
    HomeController,
    CategoryController,
    ProductController,
    VendorController,
    CartController,
    CheckoutController,
    OrderController,
    PageController,
    BlogController,
    WishlistController,
    CompareController,
    SearchController,
    ContactController,
    AccountController,
};
use App\Http\Controllers\Frontend\Auth\{
    LoginController,
    RegisterController,
    ForgotPasswordController,
    ResetPasswordController,
};
use App\Http\Controllers\Admin\{
    DashboardController as AdminDashboardController,
    UserController as AdminUserController,
    VendorController as AdminVendorController,
    VendorPayoutController as AdminVendorPayoutController,
    RoleController as AdminRoleController,
    PermissionController as AdminPermissionController,
    ProductController as AdminProductController,
    CategoryController as AdminCategoryController,
    BrandController as AdminBrandController,
    AttributeController as AdminAttributeController,
    BundleController as AdminBundleController,
    OrderController as AdminOrderController,
    PaymentController as AdminPaymentController,
    ShippingMethodController as AdminShippingController,
    CurrencyController as AdminCurrencyController,
    CouponController as AdminCouponController,
    CmsPageController as AdminCmsPageController,
    BlogPostController as AdminBlogPostController,
    BannerController as AdminBannerController,
    SliderController as AdminSliderController,
    ReviewController as AdminReviewController,
    ContactMessageController as AdminContactController,
    NotificationController as AdminNotificationController,
    SettingController as AdminSettingController,
    ActivityLogController as AdminActivityLogController,
    ReportController as AdminReportController,
    SeoController as AdminSeoController,
    DropdownController as AdminDropdownController,
    SearchController as AdminSearchController,
};
use App\Http\Controllers\Vendor\{
    DashboardController as VendorDashboardController,
    ProfileController as VendorProfileController,
    ProductController as VendorProductController,
    BundleController as VendorBundleController,
    InventoryController as VendorInventoryController,
    OrderController as VendorOrderController,
    PayoutController as VendorPayoutController,
    ReviewController as VendorReviewController,
    ShippingController as VendorShippingController,
    ReportController as VendorReportController,
    DocumentController as VendorDocumentController,
    BankDetailController as VendorBankDetailController,
};

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/product/quick-view/{id}', [ProductController::class, 'getQuickView'])->name('products.quick-view');

Route::get('/brands', [\App\Http\Controllers\Frontend\BrandController::class, 'index'])->name('brands.index');
Route::get('/brands/{slug}', [\App\Http\Controllers\Frontend\BrandController::class, 'show'])->name('brands.show');

Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
Route::get('/shop/{slug}', [VendorController::class, 'show'])->name('vendors.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add')->middleware('throttle:10,1');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update')->middleware('throttle:10,1');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply')->middleware('throttle:5,1');
Route::post('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::post('/cart/restore-session', [CartController::class, 'restoreSession'])->name('cart.restore-session');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process')->middleware('throttle:5,1');
Route::get('/checkout/success/{orderId}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');

Route::get('/page/{slug}', [PageController::class, 'show'])->name('pages.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
Route::post('/compare/add/{productId}', [CompareController::class, 'add'])->name('compare.add');
Route::post('/compare/remove/{productId}', [CompareController::class, 'remove'])->name('compare.remove');

Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/{keyword}', [SearchController::class, 'index'])->name('search.keyword');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit')->middleware('throttle:3,1');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
    // Demo site: registration disabled
    // Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    // Route::post('/register', [RegisterController::class, 'register'])->name('register.post')->middleware('throttle:3,1');
    Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('throttle:3,1');
    Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Currency & Language Switching
|--------------------------------------------------------------------------
*/
Route::get('/currency/{code}', function ($code) {
    $supported = ['USD', 'EUR', 'GBP', 'INR'];
    if (in_array(strtoupper($code), $supported)) {
        session(['currency' => strtoupper($code)]);
    }
    return redirect()->back();
})->name('currency.switch');

Route::get('/lang/{code}', function ($code) {
    $supported = ['en', 'es', 'fr', 'de'];
    if (in_array($code, $supported)) {
        session(['locale' => $code]);
        app()->setLocale($code);
    }
    return redirect()->back();
})->name('language.switch');

/*
|--------------------------------------------------------------------------
| Vendor Registration (Public)
|--------------------------------------------------------------------------
*/
// Demo site: vendor registration disabled
// Route::get('/vendor/register', [App\Http\Controllers\Frontend\VendorRegisterController::class, 'showForm'])->name('vendor.register');
// Route::post('/vendor/register', [App\Http\Controllers\Frontend\VendorRegisterController::class, 'register'])->name('vendor.register.post');

/*
|--------------------------------------------------------------------------
| Sitemap
|--------------------------------------------------------------------------
*/
Route::get('/sitemap', function () {
    $pages = \App\Models\CmsPage::active()->get();
    $categories = \App\Models\Category::where('status', 'active')->get();
    $products = \App\Models\Product::where('status', 'active')->get();
    return view('frontend.partials.sitemap', compact('pages', 'categories', 'products'));
})->name('sitemap');

/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/
Route::post('/review/{productId}', [AccountController::class, 'storeReview'])->name('review.store')->middleware('auth');

Route::middleware(['auth'])->prefix('account')->name('customer.')->group(function () {
    Route::get('/', [AccountController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
    Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::post('/password', [AccountController::class, 'changePassword'])->name('password.change');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{id}/return', [OrderController::class, 'returnOrder'])->name('orders.return');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/toggle/{productId}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/addresses', [AccountController::class, 'addresses'])->name('addresses');
    Route::post('/addresses', [AccountController::class, 'storeAddress'])->name('addresses.store');
    Route::post('/addresses/{id}', [AccountController::class, 'updateAddress'])->name('addresses.update');
    Route::post('/addresses/{id}/delete', [AccountController::class, 'deleteAddress'])->name('addresses.delete');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is.admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('search', [AdminSearchController::class, 'index'])->name('search');

    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::resource('users', AdminUserController::class);
    Route::resource('vendors', AdminVendorController::class);
    Route::post('vendors/{id}/approve', [AdminVendorController::class, 'approve'])->name('vendors.approve');
    Route::post('vendors/{id}/reject', [AdminVendorController::class, 'reject'])->name('vendors.reject');
    Route::post('vendors/{id}/suspend', [AdminVendorController::class, 'suspend'])->name('vendors.suspend');

    Route::get('vendor-payouts', [AdminVendorPayoutController::class, 'index'])->name('vendor-payouts.index');
    Route::post('vendor-payouts/{id}/process', [AdminVendorPayoutController::class, 'process'])->name('vendor-payouts.process');

    Route::resource('roles', AdminRoleController::class);
    Route::resource('permissions', AdminPermissionController::class);
    Route::resource('products', AdminProductController::class);
    Route::delete('products/image/delete/{id}', [AdminProductController::class, 'deleteImage'])->name('products.image.delete');
    Route::resource('categories', AdminCategoryController::class);
    Route::post('categories/reorder', [AdminCategoryController::class, 'reorder'])->name('categories.reorder');
    Route::resource('brands', AdminBrandController::class);
    Route::resource('attributes', AdminAttributeController::class);
    Route::resource('bundles', AdminBundleController::class);

    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('orders/{id}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');

    Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/{id}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::post('payments/{id}/refund', [AdminPaymentController::class, 'refund'])->name('payments.refund');

    Route::resource('shipping', AdminShippingController::class);
    Route::resource('currencies', AdminCurrencyController::class);
    Route::post('currencies/update-rates', [AdminCurrencyController::class, 'updateRates'])->name('currencies.update-rates');
    Route::resource('coupons', AdminCouponController::class);
    Route::resource('cms', AdminCmsPageController::class);
    Route::resource('blog', AdminBlogPostController::class);
    Route::resource('banners', AdminBannerController::class);
    Route::resource('sliders', AdminSliderController::class);

    Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::get('reviews/{id}', [AdminReviewController::class, 'show'])->name('reviews.show');
    Route::post('reviews/{id}/approve', [AdminReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('reviews/{id}/reject', [AdminReviewController::class, 'reject'])->name('reviews.reject');
    Route::delete('reviews/{id}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('contacts', [AdminContactController::class, 'index'])->name('contacts.index');
    Route::get('contacts/{id}', [AdminContactController::class, 'show'])->name('contacts.show');
    Route::post('contacts/{id}/reply', [AdminContactController::class, 'reply'])->name('contacts.reply');

    Route::get('notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{id}/read', [AdminNotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('notifications/read-all', [AdminNotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [AdminSettingController::class, 'update'])->name('settings.update');

    Route::get('activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('activity-logs/{id}', [AdminActivityLogController::class, 'show'])->name('activity-logs.show');

    Route::get('reports', function () {
        return redirect()->route('admin.reports.sales');
    })->name('reports.index');
    Route::get('reports/sales', [AdminReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/products', [AdminReportController::class, 'products'])->name('reports.products');
    Route::get('reports/vendors', [AdminReportController::class, 'vendors'])->name('reports.vendors');
    Route::get('reports/customers', [AdminReportController::class, 'customers'])->name('reports.customers');
    Route::get('reports/orders', [AdminReportController::class, 'orders'])->name('reports.orders');

    Route::get('seo', [AdminSeoController::class, 'index'])->name('seo.index');
    Route::post('seo', [AdminSeoController::class, 'update'])->name('seo.update');

    Route::get('dropdown/{type}', AdminDropdownController::class)->name('dropdown');
});

/*
|--------------------------------------------------------------------------
| Vendor Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is.vendor', 'vendor.active'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/', [VendorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');

    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/profile', [VendorProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [VendorProfileController::class, 'update'])->name('profile.update');

    Route::resource('products', VendorProductController::class);
    Route::delete('products/image/delete/{id}', [VendorProductController::class, 'deleteImage'])->name('products.image.delete');
    Route::resource('bundles', VendorBundleController::class);

    Route::get('/inventory', [VendorInventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/update/{id}', [VendorInventoryController::class, 'update'])->name('inventory.update');
    Route::post('/inventory/bulk-update', [VendorInventoryController::class, 'bulkUpdate'])->name('inventory.bulk-update');

    Route::get('/orders', [VendorOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [VendorOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [VendorOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/payouts', [VendorPayoutController::class, 'index'])->name('payouts.index');
    Route::get('/payouts/{id}', [VendorPayoutController::class, 'show'])->name('payouts.show');

    Route::get('/reviews', [VendorReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{id}/reply', [VendorReviewController::class, 'reply'])->name('reviews.reply');

    Route::get('/shipping', [VendorShippingController::class, 'index'])->name('shipping.index');
    Route::post('/shipping/{id}', [VendorShippingController::class, 'update'])->name('shipping.update');

    Route::get('/reports', [VendorReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/sales', [VendorReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/products', [VendorReportController::class, 'products'])->name('reports.products');

    Route::get('/documents', [VendorDocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents/upload', [VendorDocumentController::class, 'upload'])->name('documents.upload');
    Route::delete('/documents/{id}', [VendorDocumentController::class, 'delete'])->name('documents.delete');

    Route::get('/bank-details', [VendorBankDetailController::class, 'edit'])->name('bank-details.edit');
    Route::post('/bank-details', [VendorBankDetailController::class, 'update'])->name('bank-details.update');
});
