<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RsvpConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $guest;
    public $babyShower;

    /**
     * Create a new message instance.
     */
    public function __construct($guest, $babyShower)
    {
        $this->guest = $guest;
        $this->babyShower = $babyShower;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '¡Asistencia Confirmada! - ' . ($this->babyShower->baby_name ?? 'Baby Shower'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.rsvp',
        );
    }
}
