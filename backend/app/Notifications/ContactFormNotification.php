<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactFormNotification extends Notification
{
    use Queueable;

    public $name;
    public $email;
    public $subject;
    public $messageText;

    /**
     * Create a new notification instance.
     */
    public function __construct($name, $email, $subject, $message)
    {
        $this->name = $name;
        $this->email = $email;
        $this->subject = $subject;
        $this->messageText = $message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->subject 
            ? 'Pesan Baru dari Contact Form - ' . $this->subject 
            : 'Pesan Baru dari Contact Form';

        $mailMessage = (new MailMessage)
            ->subject($subject)
            ->greeting('Halo!')
            ->line('Anda menerima pesan baru dari form contact website.')
            ->line('**Nama:** ' . $this->name)
            ->line('**Email:** ' . $this->email);

        if ($this->subject) {
            $mailMessage->line('**Subject:** ' . $this->subject);
        }

        $mailMessage->line('**Pesan:**')
            ->line($this->messageText)
            ->line('---')
            ->line('Email ini dikirim dari form contact website Villa Agency')
            ->action('Balas Email', 'mailto:' . $this->email);

        // Set reply-to if email is valid
        if (filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $mailMessage->replyTo($this->email, $this->name);
        }

        return $mailMessage;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->messageText,
        ];
    }
}






























