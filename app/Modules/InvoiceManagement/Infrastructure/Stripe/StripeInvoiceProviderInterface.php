<?php

namespace App\Modules\InvoiceManagement\Infrastructure\Stripe;

use App\Models\Exhibitor;
use App\Modules\InvoiceManagement\Contracts\InvoiceProviderInterface;
use App\Modules\InvoiceManagement\DTO\CreateInvoiceDto;
use App\Modules\InvoiceManagement\Exceptions\CustomerCreationException;
use App\Modules\InvoiceManagement\Exceptions\InvoiceCancellationException;
use App\Modules\InvoiceManagement\Exceptions\InvoiceCreationException;
use App\Modules\InvoiceManagement\Exceptions\InvoiceURLException;
use Stripe\Exception\ApiErrorException;
use Stripe\Invoice as StripeInvoice;
use Stripe\InvoiceItem;
use Stripe\Stripe;

class StripeInvoiceProviderInterface implements InvoiceProviderInterface
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $currency = 'cad',
        private readonly int    $daysUntilDue = 14
    )
    {
        Stripe::setApiKey($this->apiKey);
    }

    public function createInvoice(CreateInvoiceDto $invoiceData): string
    {
        try {
            $invoice = StripeInvoice::create([
                'customer' => $invoiceData->customerId,
                'description' => $invoiceData->description,
                'collection_method' => 'send_invoice',
                'days_until_due' => $invoiceData->daysUntilDue ?? $this->daysUntilDue,
                'auto_advance' => false,
                'currency' => $invoiceData->currency ?? $this->currency,
                'automatic_tax' => ['enabled' => true],
            ]);

            foreach ($invoiceData->items as $item) {
                InvoiceItem::create([
                    'customer' => $invoiceData->customerId,
                    'invoice' => $invoice->id,
                    'amount' => $item->amount,
                    'description' => $item->description,
                ]);
            }

            $invoice->finalizeInvoice();

            return $invoice->id;
        } catch (ApiErrorException $e) {
            throw new InvoiceCreationException('Erreur lors de la création de la facture: ' . $e->getMessage(), 0, $e);
        }
    }

    public function createOrGetExhibitorCustomerId(Exhibitor $exhibitor): string
    {
        try {
            $customerData = [
                'name' => $exhibitor->firstname . ' ' . $exhibitor->lastname,
                'address' => [
                    'line1' => $exhibitor->address->street_address,
                    'city' => $exhibitor->address->city,
                    'state' => $exhibitor->address->state,
                    'postal_code' => $exhibitor->address->postal_code,
                    'country' => $exhibitor->address->country,
                ],
            ];

            $customer = $exhibitor->createOrGetStripeCustomer($customerData);

            $exhibitor->updateStripeCustomer($customerData);

            return $customer->id;

        } catch (ApiErrorException $e) {
            throw new CustomerCreationException('Erreur lors de la création du client Stripe: ' . $e->getMessage(), 0, $e);
        }
    }

    public function getInvoiceUrl(string $invoiceId): string
    {
        try {
            $invoice = StripeInvoice::retrieve($invoiceId);

            return $invoice->hosted_invoice_url;
        } catch (ApiErrorException $e) {
            throw new InvoiceURLException("Erreur lors de la récupération de l'URL de la facture: " . $e->getMessage(), 0, $e);
        }
    }

    public function getInvoiceAdminUrl(string $invoiceId): string
    {
        $dashboardUrl = config('payments.invoice_dashboard_url');

        if (!$dashboardUrl) {
            throw new InvoiceURLException("L'URL du dashboard de facturation n'est pas configurée.");
        }

        return rtrim($dashboardUrl, '/') . '/invoices/' . $invoiceId;
    }

    public function cancelInvoice(string $invoiceId): bool
    {
        try {
            $invoice = StripeInvoice::retrieve($invoiceId);

            // Stripe ne permet d'annuler que les factures non payées
            if ($invoice->status === 'paid') {
                return false; // On ne peut pas annuler une facture déjà payée
            }

            if ($invoice->status === 'draft') {
                // Si c'est un brouillon, on le supprime
                $invoice->delete();

                return true;
            }

            if (in_array($invoice->status, ['open', 'uncollectible'])) {
                // Si la facture est envoyée mais pas payée, on la marque comme annulée
                $invoice->voidInvoice();

                return true;
            }

            return false;
        } catch (ApiErrorException $e) {
            throw new InvoiceCancellationException("Erreur lors de l'annulation de la facture: " . $e->getMessage(), 0, $e);
        }
    }
}
