<?php

namespace App\Mail;

use App\Models\Vendor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VendorRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Vendor $vendor;
    public ?string $reason;

    public function __construct(Vendor $vendor, ?string $reason = null)
    {
        $this->vendor = $vendor;
        $this->reason = $reason;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Vendor Account Update - ' . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.vendor-rejected',
            with: [
                'vendor' => $this->vendor,
                'reason' => $this->reason,
            ],
        );
    }
}
