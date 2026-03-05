<?php

namespace App\Mail;

use App\Models\Usuario;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RecuperarContrasenaMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  Usuario  $usuario  Usuario que solicita el reset
     * @param  string  $token  Token de reset generado por Laravel
     */
    public function __construct(
        public readonly Usuario $usuario,
        public readonly string $token,
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Recupera tu contraseña en PatitasPerdidas',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $resetUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $this->usuario->correo_electronico,
        ], absolute: false));

        return new Content(
            view: 'emails.recuperar-contrasena',
            with: [
                'usuario' => $this->usuario,
                'resetUrl' => $resetUrl,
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
