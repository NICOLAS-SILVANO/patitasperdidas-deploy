<?php

namespace App\Mail;

use App\Models\Usuario;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CuentaSuspendidaMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  Usuario  $usuario  Usuario suspendido
     * @param  string|null  $razon  Motivo de la suspensión
     * @param  bool  $porAdmin  true si fue un admin quien suspendió
     */
    public function __construct(
        public readonly Usuario $usuario,
        public readonly ?string $razon = null,
        public readonly bool $porAdmin = false,
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tu cuenta en PatitasPerdidas ha sido suspendida',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.cuenta-suspendida',
            with: [
                'usuario' => $this->usuario,
                'razon' => $this->razon,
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
