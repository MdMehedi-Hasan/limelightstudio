<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderApproved extends Mailable
{
    /** @param string|null $zipPath personal ZIP to attach (null = link only) */
    public function __construct(public Order $order, public ?string $zipPath = null, public ?string $zipName = null) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Limelight Studio — Order {$this->order->code} confirmed",
            replyTo: [new Address(Setting::get('admin_email'), 'Limelight Studio')],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-approved',
            text: 'emails.order-approved-text',
            with: [
                'attached' => (bool) $this->zipPath,
                'link' => $this->order->downloadUrl(),
                'days' => (int) Setting::get('download_days', 7),
            ],
        );
    }

    public function attachments(): array
    {
        return $this->zipPath
            ? [Attachment::fromPath($this->zipPath)->as($this->zipName)->withMime('application/zip')]
            : [];
    }
}
