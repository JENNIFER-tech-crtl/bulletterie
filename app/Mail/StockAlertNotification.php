<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StockAlertNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $event;
    public $ticketType;
    public $recipientRole;

    /**
     * Create a new message instance.
     */
    public function __construct($event, $ticketType, $recipientRole = 'Organisateur')
    {
        $this->event = $event;
        $this->ticketType = $ticketType;
        $this->recipientRole = $recipientRole;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "⚠️ " . ($this->recipientRole === 'Admin' ? 'Alerte Admin : ' : '') . "Rupture de Stock - " . $this->event->title,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.stock-alert',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
