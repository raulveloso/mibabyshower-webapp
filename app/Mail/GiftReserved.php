<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GiftReserved extends Mailable
{
    use Queueable, SerializesModels;

    public $guest;
    public $gift;

    /**
     * Create a new message instance.
     */
    public function __construct($guest, $gift)
    {
        $this->guest = $guest;
        $this->gift = $gift;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '¡Gracias por tu reserva de regalo! - ' . $this->gift->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.gift',
        );
    }
}