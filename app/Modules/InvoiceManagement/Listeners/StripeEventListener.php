<?php

namespace App\Modules\InvoiceManagement\Listeners;

use App\Modules\InvoiceManagement\UseCases\ProcessInvoicePaymentUseCase;
use Laravel\Cashier\Events\WebhookReceived;

class StripeEventListener
{
    public function __construct(
        protected ProcessInvoicePaymentUseCase $processInvoicePayment
    )
    {
    }

    /**
     * Handle received Stripe webhooks.
     */
    public function handle(WebhookReceived $event): void
    {
        if ($event->payload['type'] === 'invoice.payment_succeeded') {
            $providerInvoiceId = $event->payload['data']['object']['id'];

            ($this->processInvoicePayment)($providerInvoiceId);
        }
    }
}
