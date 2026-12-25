<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderRejected extends Mailable
{
    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Order {$this->order->code} — পেমেন্ট যাচাই করা যায়নি",
            replyTo: [new Address(Setting::get('admin_email'), 'Limelight Studio')],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.order-rejected', text: 'emails.order-rejected-text');
    }
}
