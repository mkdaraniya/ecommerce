<?php

namespace App\Listeners;

use App\Events\VendorRejected;
use App\Mail\VendorRejectedMail;
use Illuminate\Support\Facades\Mail;

class SendVendorRejectionNotification
{
    public function handle(VendorRejected $event): void
    {
        Mail::to($event->vendor->email)
            ->send(new VendorRejectedMail($event->vendor, $event->reason));
    }
}
