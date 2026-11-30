<?php

namespace App\Modules\ApplicationManagement\Mails\Public;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PerformerConfirmed extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Application $application,
    )
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('mails.public.application.performer.confirmed.subject'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.public.applications.performers.confirmed',
            with: [
                'name' => $this->application->exhibitor->firstname,
                'email' => $this->application->exhibitor->email,
                'market' => $this->application->market->name,
            ],
        );
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
