<?php

namespace App\Mail;

use App\Models\VendorPayout;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PayoutProcessedMail extends Mailable
{
    use Queueable, SerializesModels;

    public VendorPayout $payout;

    public function __construct(VendorPayout $payout)
    {
        $this->payout = $payout;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payout Processed - ' . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payout-processed',
            with: ['payout' => $this->payout],
        );
    }
}
