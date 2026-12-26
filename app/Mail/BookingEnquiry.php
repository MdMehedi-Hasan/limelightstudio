<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BookingEnquiry extends Mailable
{
    /** @param array $b validated booking fields + id */
    public function __construct(public array $b) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New booking enquiry {$this->b['id']} — {$this->b['name']}".($this->b['date'] ? " ({$this->b['date']})" : ''),
            replyTo: $this->b['email'] ? [new Address($this->b['email'], $this->b['name'])] : [],
        );
    }

    public function content(): Content
    {
        $b = $this->b;

        return new Content(
            view: 'emails.booking-admin',
            text: 'emails.booking-admin-text',
            with: [
                'rows' => [
                    ['Booking ID', $b['id']], ['Name', $b['name']], ['Phone', $b['phone']], ['Email', $b['email'] ?: '—'],
                    ['Event date', $b['date'] ?: 'Not fixed yet'], ['Package', $b['pkg'] ?: '—'], ['Details', $b['msg'] ?: '—'],
                ],
                'wa' => '880'.substr($b['phone'], 1),
                'admin' => route('admin.enquiries.show', $b['id']),
            ],
        );
    }
}
