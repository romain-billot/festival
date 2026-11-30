<?php

namespace App\Modules\ApplicationManagement\Strategies\Lifecycle;

use App\Models\Application;
use App\Models\Contract;
use App\Modules\ApplicationManagement\Enums\ApplicationStatus;
use App\Modules\ApplicationManagement\Exceptions\ApplicationCannotBeApprovedException;
use App\Modules\ApplicationManagement\Exceptions\ApplicationCannotBeCancelledException;
use App\Modules\ApplicationManagement\Exceptions\ApplicationCannotBeConfirmedException;
use App\Modules\ApplicationManagement\Exceptions\ApplicationCannotBeRejectedException;
use App\Modules\ApplicationManagement\Exceptions\ApplicationCannotBeWaitlistedException;
use App\Modules\ApplicationManagement\Exceptions\SpotCapacityExceededException;
use App\Modules\ApplicationManagement\Jobs\SendSpotApplicationApprovedMailAndUpdateContractSentAtJob;
use App\Modules\ApplicationManagement\Mail\ApplicationMailer;
use App\Modules\ApplicationManagement\Validators\SpotApplicationValidator;
use App\Modules\InvoiceManagement\Contracts\InvoiceProviderInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use InvalidArgumentException;
use function config;
use function now;

class SpotApplicationLifecycleStrategy implements ApplicationLifecycleStrategyInterface
{
    public function __construct(
        protected ApplicationMailer        $applicationMailer,
        protected InvoiceProviderInterface $invoiceProvider,
        protected SpotApplicationValidator $spotApplicationValidator,
    )
    {
    }

    /**
     * Approve a spot application.
     * Creates a contract and sends approval email with contract link.
     *
     * @throws SpotCapacityExceededException
     */
    public function approve(Application $application): void
    {
        if (!$application->canBeApproved()) {
            throw new ApplicationCannotBeApprovedException();
        }

        $this->validateSpotCapacity($application);

        $contractLink = DB::transaction(function () use ($application) {
            $application->update(['status' => ApplicationStatus::Approved]);
            $contract = $this->createContract($application);

            return $this->createContractLink($contract);
        });

        SendSpotApplicationApprovedMailAndUpdateContractSentAtJob::dispatch($application, $contractLink);
    }

    /**
     * @throws SpotCapacityExceededException
     */
    protected function validateSpotCapacity(Application $application): void
    {
        if (!$application->spotApplication) {
            throw new InvalidArgumentException('SpotApplication not found for this application');
        }

        $this->spotApplicationValidator->validateSpotCapacity($application->spotApplication->spot_id);
    }

    protected function createContract(Application $application): Contract
    {
        $days = config('contracts.signature_link_expiration_days');

        return Contract::create([
            'contractable_type' => Application::class,
            'contractable_id' => $application->id,
            'signature_expires_at' => now()->addDays($days),
        ]);
    }

    protected function createContractLink(Contract $contract): string
    {
        return URL::signedRoute(
            'contracts.show',
            ['contract' => $contract->id]
        );
    }

    /**
     * Confirm a spot application.
     * Spot applications must be in Approved status before being confirmed.
     */
    public function confirm(Application $application): void
    {
        if (!$application->canBeConfirmed()) {
            throw new ApplicationCannotBeConfirmedException();
        }

        $application->update(['status' => ApplicationStatus::Confirmed]);

        $this->applicationMailer->notifyExhibitorSpotConfirmed($application);
    }

    /**
     * Reject a spot application.
     * Applications must be in New status to be rejected.
     */
    public function reject(Application $application): void
    {
        if (!$application->canBeRejected()) {
            throw new ApplicationCannotBeRejectedException();
        }

        $application->update(['status' => ApplicationStatus::Rejected]);

        $this->applicationMailer->notifyExhibitorSpotRejected($application);
    }

    /**
     * Waitlist a spot application.
     * Applications must be in New status to be waitlisted.
     */
    public function waitlist(Application $application): void
    {
        if (!$application->canBeWaitlisted()) {
            throw new ApplicationCannotBeWaitlistedException();
        }

        $application->update(['status' => ApplicationStatus::Waitlisted]);

        $this->applicationMailer->notifyExhibitorSpotWaitlisted($application);
    }

    /**
     * Cancel a spot application.
     * Applications must be in Approved or Confirmed status to be cancelled.
     */
    public function cancel(Application $application): void
    {
        if (!$application->canBeCancelled()) {
            throw new ApplicationCannotBeCancelledException();
        }

        DB::transaction(function () use ($application) {
            $application->update(['status' => ApplicationStatus::Cancelled]);
            $this->handleContractCancellation($application);
            $this->handleInvoiceCancellation($application);
        });

        $this->applicationMailer->notifyExhibitorSpotCancelled($application);
    }

    protected function handleContractCancellation(Application $application): void
    {
        if ($application->contract) {
            $application->contract->markAsCancelled();
        }
    }

    protected function handleInvoiceCancellation(Application $application): void
    {
        if ($application->invoice && $application->invoice->provider_invoice_id) {
            try {
                $this->invoiceProvider->cancelInvoice($application->invoice->provider_invoice_id);
            } catch (\Exception $e) {
                Log::warning('Échec de l\'annulation automatique de la facture', [
                    'application_id' => $application->id,
                    'invoice_id' => $application->invoice->provider_invoice_id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
