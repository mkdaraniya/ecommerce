<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Permission;
use App\Models\Product;
use App\Models\Review;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vendor;
use App\Observers\CategoryObserver;
use App\Observers\OrderObserver;
use App\Observers\PaymentObserver;
use App\Observers\PermissionObserver;
use App\Observers\ProductObserver;
use App\Observers\ReviewObserver;
use App\Observers\RoleObserver;
use App\Observers\SettingObserver;
use App\Observers\UserObserver;
use App\Observers\VendorObserver;
use App\Services\Cart\CartService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class, function ($app) {
            return new CartService();
        });
    }

    public function boot(): void
    {
        $this->registerObservers();
        $this->setLocale();
    }

    protected function registerObservers(): void
    {
        User::observe(UserObserver::class);
        Product::observe(ProductObserver::class);
        Category::observe(CategoryObserver::class);
        Order::observe(OrderObserver::class);
        Vendor::observe(VendorObserver::class);
        Payment::observe(PaymentObserver::class);
        Review::observe(ReviewObserver::class);
        Setting::observe(SettingObserver::class);
        Permission::observe(PermissionObserver::class);
        Role::observe(RoleObserver::class);
    }

    protected function setLocale(): void
    {
        $locale = session('locale', config('app.locale'));
        app()->setLocale($locale);
    }
}
