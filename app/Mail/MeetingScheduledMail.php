<?php

namespace App\Mail;

use App\Models\CalendarEvent;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MeetingScheduledMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public CalendarEvent $event,
        public User $creator,
        public string $calendarLink,
        public ?User $recipient = null
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New meeting scheduled: ' . $this->event->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.meeting-scheduled',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
