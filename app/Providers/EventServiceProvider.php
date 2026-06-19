<?php

namespace App\Providers;

use App\Events\OrderPlaced;
use App\Events\OrderStatusChanged;
use App\Events\PaymentCompleted;
use App\Events\PaymentFailed;
use App\Events\ReviewSubmitted;
use App\Events\StockLow;
use App\Events\UserLoggedIn;
use App\Events\UserRegistered;
use App\Events\VendorApproved;
use App\Events\VendorRejected;
use App\Listeners\CacheUserPermissionsOnLogin;
use App\Listeners\ClearCartOnOrder;
use App\Listeners\LogOrderActivity;
use App\Listeners\LogUserActivity;
use App\Listeners\SendOrderConfirmation;
use App\Listeners\SendOrderStatusNotification;
use App\Listeners\SendPaymentFailedNotification;
use App\Listeners\SendPaymentReceipt;
use App\Listeners\SendReviewNotification;
use App\Listeners\SendStockAlert;
use App\Listeners\SendVendorApprovalNotification;
use App\Listeners\SendVendorRejectionNotification;
use App\Listeners\SendWelcomeEmail;
use App\Listeners\UpdateProductStock;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        UserRegistered::class => [
            SendWelcomeEmail::class,
        ],
        UserLoggedIn::class => [
            LogUserActivity::class,
            CacheUserPermissionsOnLogin::class,
        ],
        \Illuminate\Auth\Events\Login::class => [
            CacheUserPermissionsOnLogin::class,
        ],
        OrderPlaced::class => [
            SendOrderConfirmation::class,
            UpdateProductStock::class,
            ClearCartOnOrder::class,
        ],
        OrderStatusChanged::class => [
            SendOrderStatusNotification::class,
            LogOrderActivity::class,
        ],
        PaymentCompleted::class => [
            SendPaymentReceipt::class,
        ],
        PaymentFailed::class => [
            SendPaymentFailedNotification::class,
        ],
        VendorApproved::class => [
            SendVendorApprovalNotification::class,
        ],
        VendorRejected::class => [
            SendVendorRejectionNotification::class,
        ],
        ReviewSubmitted::class => [
            SendReviewNotification::class,
        ],
        StockLow::class => [
            SendStockAlert::class,
        ],
    ];

    public function boot(): void
    {
        parent::boot();
    }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
