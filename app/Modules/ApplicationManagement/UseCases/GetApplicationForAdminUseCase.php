<?php

namespace App\Modules\ApplicationManagement\UseCases;

use App\Models\Application;
use App\Modules\ApplicationManagement\DTO\AddressDetailsForAdminDto;
use App\Modules\ApplicationManagement\DTO\ContractDetailsForAdminDto;
use App\Modules\ApplicationManagement\DTO\ExhibitorDetailsForAdminDto;
use App\Modules\ApplicationManagement\DTO\ExhibitorImageDetailsForAdminDto;
use App\Modules\ApplicationManagement\DTO\InvoiceDetailsForAdminDto;
use App\Modules\ApplicationManagement\DTO\MarketDetailsForAdminDto;
use App\Modules\ApplicationManagement\DTO\PerformerApplicationDetailsForAdminDto;
use App\Modules\ApplicationManagement\DTO\PresenceDayDetailsForAdminDto;
use App\Modules\ApplicationManagement\DTO\SpotApplicationDetailsForAdminDto;
use App\Modules\ApplicationManagement\DTO\SpotDetailsForAdminDto;
use App\Modules\ApplicationManagement\DTO\WorkshopApplicationDetailsForAdminDto;
use App\Modules\ApplicationManagement\DTO\WorkshopSessionDetailsForAdminDto;
use App\Modules\ExhibitorManagement\DTO\ExhibitorCategorieDetailsDto;
use App\Modules\InvoiceManagement\Contracts\InvoiceProviderInterface;
use App\Modules\Shared\Enums\ApplicationType;
use Illuminate\Support\Facades\URL;
use InvalidArgumentException;

readonly class GetApplicationForAdminUseCase
{
    public function __construct(
        protected InvoiceProviderInterface $invoiceProvider
    )
    {
    }

    public function __invoke(Application $application)
    {
        if ($application->isNotSeen()) {
            $application->markAsSeen();
        }

        return match ($application->type) {
            ApplicationType::Spot => $this->getSpotApplicationDetails($application),
            ApplicationType::Workshop => $this->getWorkshopApplicationDetails($application),
            ApplicationType::Performer => $this->getPerformerApplicationDetails($application),
            default => throw new InvalidArgumentException("Unsupported application type: {$application->type}")
        };
    }

    protected function getSpotApplicationDetails(Application $application): SpotApplicationDetailsForAdminDto
    {
        $spotApplication = $application->spotApplication;

        return new SpotApplicationDetailsForAdminDto(
            id: $application->id,
            type: $application->type->value,
            status: $application->status->value,
            standId: $spotApplication->stand_id,
            spotSharing: $spotApplication->spot_sharing,
            informationSharing: $spotApplication->information_sharing,
            needLargerSpace: $spotApplication->need_larger_space,
            needLargerSpaceDetails: $spotApplication->need_larger_space_details,
            locationPreference: $spotApplication->location_preference,
            requirements: $spotApplication->requirements,
            notes: $spotApplication->notes,
            market: $this->getMarketDetails($application),
            exhibitor: $this->getExhibitorDetails($application),
            spot: new SpotDetailsForAdminDto(
                id: $spotApplication->spot->id,
                name: $spotApplication->spot->name,
            ),
            availableSpots: $application->market->spots
                ->filter(fn($spot) => $spot->remainingCapacity() > 0 || $spot->id === $spotApplication->spot_id)
                ->map(fn($spot) => new SpotDetailsForAdminDto(
                    id: $spot->id,
                    name: $spot->name,
                ))
                ->values()
                ->all(),
            presenceDays: $spotApplication->presenceDays?->map(fn($day) => new PresenceDayDetailsForAdminDto(
                id: $day->id,
                date: $day->date
            ))?->all(),
            contract: $this->getContractDetails($application),
            invoice: $this->getInvoiceDetails($application),
            availableActions: [
                'approve' => $application->canBeApproved(),
                'confirm' => $application->canBeConfirmed(),
                'reject' => $application->canBeRejected(),
                'waitlist' => $application->canBeWaitlisted(),
                'cancel' => $application->canBeCancelled(),
            ],
        );
    }

    protected function getMarketDetails(Application $application): MarketDetailsForAdminDto
    {
        $market = $application->market;

        return new MarketDetailsForAdminDto(
            id: $market->id,
            name: $market->name,
            image: $market->image,
            startDate: $market->start_date,
            endDate: $market->end_date
        );
    }

    protected function getExhibitorDetails(Application $application): ExhibitorDetailsForAdminDto
    {
        $exhibitor = $application->exhibitor;

        return new ExhibitorDetailsForAdminDto(
            id: $exhibitor->id,
            firstname: $exhibitor->firstname,
            lastname: $exhibitor->lastname,
            email: $exhibitor->email,
            pronoun: $exhibitor->pronoun,
            phone: $exhibitor->phone,
            company: $exhibitor->company,
            address: AddressDetailsForAdminDto::fromModel($exhibitor->address),
            socialMedia: $exhibitor->social_media,
            description: $exhibitor->description,
            otherCategory: $exhibitor->other_category,
            notes: $exhibitor->notes,
            categories: $exhibitor->exhibitorCategories->map(fn($category) => new ExhibitorCategorieDetailsDto(
                id: $category->id,
                name: $category->name
            ))->toArray(),
            images: $exhibitor->images->map(fn($image) => new ExhibitorImageDetailsForAdminDto(
                id: $image->id,
                image: $image->image
            ))->toArray()
        );
    }

    protected function getContractDetails(Application $application): ?ContractDetailsForAdminDto
    {
        $contract = $application->contract;

        if (!$contract) {
            return null;
        }

        $isPendingSignature = !$contract->signed_at
            && $contract->signature_expires_at
            && $contract->signature_expires_at->isFuture();

        return new ContractDetailsForAdminDto(
            id: $contract->id,
            signedAt: $contract->signed_at?->toISOString(),
            signatureExpiresAt: $contract->signature_expires_at?->toISOString(),
            link: $contract->pdf_path,
            signingUrl: $isPendingSignature ? URL::signedRoute('contracts.show', ['contract' => $contract->id]) : null,
        );
    }

    protected function getInvoiceDetails(Application $application): ?InvoiceDetailsForAdminDto
    {
        if (!$application->invoice) {
            return null;
        }

        try {
            $invoiceAdminUrl = $this->invoiceProvider->getInvoiceAdminUrl($application->invoice->provider_invoice_id);
        } catch (\Exception $e) {
            $invoiceAdminUrl = null;
        }

        $invoicePublicUrl = null;
        if (!$application->invoice->paid_at) {
            try {
                $invoicePublicUrl = $this->invoiceProvider->getInvoiceUrl($application->invoice->provider_invoice_id);
            } catch (\Exception $e) {
                $invoicePublicUrl = null;
            }
        }

        return new InvoiceDetailsForAdminDto(
            id: $application->invoice->id,
            providerInvoiceId: $application->invoice->provider_invoice_id,
            adminUrl: $invoiceAdminUrl,
            publicUrl: $invoicePublicUrl,
            paidAt: $application->invoice->paid_at?->toISOString()
        );
    }

    protected function getWorkshopApplicationDetails(Application $application): WorkshopApplicationDetailsForAdminDto
    {
        $workshopApplication = $application->workshopApplication;

        return new WorkshopApplicationDetailsForAdminDto(
            id: $application->id,
            type: $application->type->value,
            status: $application->status->value,
            candidateDescription: $workshopApplication->candidate_description,
            duration: $workshopApplication->duration,
            flexibleDuration: $workshopApplication->flexible_duration,
            maxCapacity: $workshopApplication->max_capacity,
            cost: $workshopApplication->cost,
            participantCost: $workshopApplication->participant_cost,
            requirements: $workshopApplication->requirements,
            paymentType: $workshopApplication->payment_type,
            animatorFee: $workshopApplication->animator_fee,
            participantPrice: $workshopApplication->participant_price,
            notes: $workshopApplication->notes,
            market: $this->getMarketDetails($application),
            exhibitor: $this->getExhibitorDetails($application),
            sessions: $workshopApplication->sessions?->map(fn($session) => new WorkshopSessionDetailsForAdminDto(
                id: $session->id,
                datetime: $session->datetime->toISOString()
            ))?->all(),
            contract: $this->getContractDetails($application),
            invoice: $this->getInvoiceDetails($application),
            availableActions: [
                'approve' => $application->canBeApproved(),
                'confirm' => $application->canBeConfirmed(),
                'reject' => $application->canBeRejected(),
                'waitlist' => $application->canBeWaitlisted(),
                'cancel' => $application->canBeCancelled(),
            ],
        );
    }

    protected function getPerformerApplicationDetails(Application $application): PerformerApplicationDetailsForAdminDto
    {
        $performerApplication = $application->performerApplication;

        return new PerformerApplicationDetailsForAdminDto(
            id: $application->id,
            type: $application->type->value,
            status: $application->status->value,
            candidateDescription: $performerApplication->candidate_description,
            duration: $performerApplication->duration,
            flexibleDuration: $performerApplication->flexible_duration,
            cost: $performerApplication->cost,
            requirements: $performerApplication->requirements,
            notes: $performerApplication->notes,
            market: $this->getMarketDetails($application),
            exhibitor: $this->getExhibitorDetails($application),
            contract: $this->getContractDetails($application),
            invoice: $this->getInvoiceDetails($application),
            availableActions: [
                'approve' => $application->canBeApproved(),
                'confirm' => $application->canBeConfirmed(),
                'reject' => $application->canBeRejected(),
                'waitlist' => $application->canBeWaitlisted(),
                'cancel' => $application->canBeCancelled(),
            ],
        );
    }
}
