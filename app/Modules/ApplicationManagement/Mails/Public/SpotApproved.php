<?php

namespace App\Modules\ApplicationManagement\Mails\Public;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SpotApproved extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Application $application,
        public string      $contractLink
    )
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('mails.public.application.spot.approved.subject'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.public.applications.spots.approved',
            with: [
                'name' => $this->application->exhibitor->firstname,
                'email' => $this->application->exhibitor->email,
                'market' => $this->application->market->name,
                'contractLink' => $this->contractLink,
                'days' => config('contracts.signature_link_expiration_days'),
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
