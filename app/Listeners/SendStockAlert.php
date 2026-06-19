<?php

namespace App\Listeners;

use App\Events\StockLow;
use App\Mail\LowStockAlertMail;
use Illuminate\Support\Facades\Mail;

class SendStockAlert
{
    public function handle(StockLow $event): void
    {
        $vendor = $event->product->vendor;
        if ($vendor && $vendor->email) {
            Mail::to($vendor->email)
                ->send(new LowStockAlertMail($event->product, $event->currentStock));
        }
    }
}
