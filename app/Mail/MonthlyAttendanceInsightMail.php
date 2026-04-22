<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MonthlyAttendanceInsightMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public array $payload
    ) {
    }

    public function envelope(): Envelope
    {
        $month = $this->payload['month_label'] ?? ($this->payload['month'] ?? '');

        return new Envelope(
            subject: 'Monthly attendance report - ' . $month,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.monthly-attendance-insight',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
