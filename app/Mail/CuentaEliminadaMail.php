<?php

namespace App\Mail;

use App\Models\Usuario;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CuentaEliminadaMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  Usuario  $usuario  Usuario eliminado (datos antes del delete)
     * @param  bool  $porAdmin  true si fue un admin quien eliminó
     */
    public function __construct(
        public readonly Usuario $usuario,
        public readonly bool $porAdmin = false,
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tu cuenta en PatitasPerdidas ha sido eliminada',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.cuenta-eliminada',
            with: [
                'usuario' => $this->usuario,
                'porAdmin' => $this->porAdmin,
            ],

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
