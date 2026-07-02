<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\TicketOrder;

class NewPaymentUploadMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public TicketOrder $order)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🔔 Ada Bukti Pembayaran Baru - ' . $this->order->event->nama_event,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-payment-upload',
            with: [
                'order' => $this->order,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
