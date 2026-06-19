<?php

namespace App\Events;

use App\Models\Vendor;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VendorRejected implements ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Vendor $vendor;
    public ?string $reason;

    public function __construct(Vendor $vendor, ?string $reason = null)
    {
        $this->vendor = $vendor;
        $this->reason = $reason;
    }
}
