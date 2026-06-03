<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendPDFMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pdf;
    public $certificado;
    public $certificado_nombre;
    public $certificado_curso;
    public $certificado_codigo;
    
    /**
     * Create a new message instance.
     */
    public function __construct($pdf, $nombre, $curso,  $codigo)
    {
        $this->pdf = $pdf;
        $this->certificado_nombre = $nombre;
        $this->certificado_curso = $curso;
        $this->certificado_codigo = $codigo;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'CERTIFICADO - '. $this->certificado_nombre ?? date('Y-m-d H:i:s'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'main-1.verificar.certificados.email.plantilla',
            with: [
                'certificado_nombre' => $this->certificado_nombre,
                'certificado_curso' => $this->certificado_curso
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [Attachment::fromData(fn() => $this->pdf, $this->certificado_codigo .'.pdf')];
    }
    
}
