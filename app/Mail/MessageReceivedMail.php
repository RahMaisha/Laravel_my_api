<?php

namespace App\Mail;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MessageReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Message $messageData; // <-- store the model

    public function __construct(Message $message)
    {
        $this->messageData = $message;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Message Received',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.message_received', // <-- blade file
            with: [
                'name' => $this->messageData->name,
                'phone' => $this->messageData->phone,
                'email' => $this->messageData->email,
                'bodyMessage' => $this->messageData->message, // <-- rename
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
