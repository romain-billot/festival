<?php

namespace App\Modules\ContractManagement\Mails\Public;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContractResent extends Mailable implements ShouldQueue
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
            subject: __('mails.public.contract.resent.subject', ['market' => $this->application->market->name]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.public.contracts.resent',
            with: [
                'name' => $this->application->exhibitor->firstname,
                'email' => $this->application->exhibitor->email,
                'market' => $this->application->market->name,
                'contractLink' => $this->contractLink,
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