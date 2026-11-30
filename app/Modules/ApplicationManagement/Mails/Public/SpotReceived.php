<?php

namespace App\Modules\ApplicationManagement\Mails\Public;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SpotReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Application $application)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('mails.public.application.spot.received.subject'),
        );
    }

    public function content(): Content
    {
        $locale = $this->application->exhibitor->locale;

        $name = $this->application->exhibitor->firstname;
        $deadline = $this->application->market->confirmation_deadline->translatedFormat($locale === 'fr' ?
            'd F Y' : 'F d, Y');

        return new Content(
            view: 'emails.public.applications.spots.received',
            with: [
                'name' => $name,
                'deadline' => $deadline,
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
