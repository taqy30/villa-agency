<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $email;
    public $subject;
    public $messageText;

    /**
     * Create a new message instance.
     */
    public function __construct($name, $email, $subject, $message)
    {
        $this->name = $name;
        $this->email = $email;
        $this->subject = $subject;
        $this->messageText = $message;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->subject 
            ? 'Pesan Baru dari Contact Form - ' . $this->subject 
            : 'Pesan Baru dari Contact Form';
        
        // Validate email before using as replyTo
        $replyToEmail = filter_var($this->email, FILTER_VALIDATE_EMAIL) ? $this->email : null;
        $replyToName = $this->name ?: 'Contact Form User';
        
        $envelope = new Envelope(
            subject: $subject,
        );
        
        // Only set replyTo if email is valid
        if ($replyToEmail) {
            $envelope->replyTo($replyToEmail, $replyToName);
        }
        
        return $envelope;
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-form',
            with: [
                'name' => $this->name,
                'email' => $this->email,
                'subject' => $this->subject,
                'messageText' => $this->messageText,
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
