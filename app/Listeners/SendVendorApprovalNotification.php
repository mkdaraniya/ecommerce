<?php

namespace App\Listeners;

use App\Events\VendorApproved;
use App\Mail\VendorApprovedMail;
use Illuminate\Support\Facades\Mail;

class SendVendorApprovalNotification
{
    public function handle(VendorApproved $event): void
    {
        Mail::to($event->vendor->email)
            ->send(new VendorApprovedMail($event->vendor));
    }
}
