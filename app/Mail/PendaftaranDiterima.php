<?php

namespace App\Mail;

use App\Models\Pendaftaran; 
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PendaftaranDiterima extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Properti publik ini akan otomatis tersedia di file view email
     */
    public Pendaftaran $pendaftaran;

    /**
     * Create a new message instance.
     *
     * @param Pendaftaran $pendaftaran Data pendaftaran dari controller
     */
    public function __construct(Pendaftaran $pendaftaran)
    {
        $this->pendaftaran = $pendaftaran;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi Pendaftaran Kelas AfterSchola', // <-- Subjek Email
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Gunakan view Markdown yang kita buat
        return new Content(
            markdown: 'emails.pendaftaran-diterima',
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