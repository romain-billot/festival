<?php

namespace App\Modules\MarketManagement\UseCases\Market;

use App\Models\Application;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Market;
use App\Modules\ApplicationManagement\Enums\ApplicationStatus;
use App\Modules\MarketManagement\DTO\MarketReadinessCheckDto;

readonly class CheckMarketReadinessUseCase
{
    public function __invoke(Market $market): MarketReadinessCheckDto
    {
        // 1. Spots confirmés sans stand_id
        $confirmedSpotsWithoutStandId = $market->spotApplications()
            ->whereHas('application', fn($q) => $q->where('status', ApplicationStatus::Confirmed))
            ->whereNull('stand_id')
            ->count();

        // 2. Contrats non signés pour ce marché
        $unsignedContracts = Contract::query()
            ->whereHasMorph('contractable', [Application::class], function ($q) use ($market) {
                $q->where('market_id', $market->id);
            })
            ->whereNull('signed_at')
            ->whereNull('cancelled_at')
            ->count();

        // 3. Factures non payées pour ce marché
        $unpaidInvoices = Invoice::query()
            ->whereHasMorph('invoiceable', [Application::class], function ($q) use ($market) {
                $q->where('market_id', $market->id);
            })
            ->whereNull('paid_at')
            ->count();

        // 4. Applications approuvées (en attente de confirmation)
        $approvedApplications = $market->applications()
            ->where('status', ApplicationStatus::Approved)
            ->count();

        // 5. Applications sur liste d'attente
        $waitlistedApplications = $market->applications()
            ->where('status', ApplicationStatus::Waitlisted)
            ->count();

        // 6. Workshops confirmés sans sessions
        $confirmedWorkshopsWithoutSessions = $market->workshopApplications()
            ->whereHas('application', fn($q) => $q->where('status', ApplicationStatus::Confirmed))
            ->whereDoesntHave('sessions')
            ->count();

        // 7. Workshops confirmés sans type de paiement défini
        $workshopsWithoutPaymentType = $market->workshopApplications()
            ->whereHas('application', fn($q) => $q->where('status', ApplicationStatus::Confirmed))
            ->whereNull('payment_type')
            ->count();

        // 8. Stand IDs dupliqués (même identifiant utilisé plusieurs fois)
        $duplicateStandIds = $market->spotApplications()
            ->whereHas('application', fn($q) => $q->where('status', ApplicationStatus::Confirmed))
            ->whereNotNull('stand_id')
            ->select('stand_id')
            ->groupBy('stand_id')
            ->havingRaw('count(*) > 1')
            ->count();

        return new MarketReadinessCheckDto(
            confirmedSpotsWithoutStandId: $confirmedSpotsWithoutStandId,
            unsignedContracts: $unsignedContracts,
            unpaidInvoices: $unpaidInvoices,
            approvedApplications: $approvedApplications,
            waitlistedApplications: $waitlistedApplications,
            confirmedWorkshopsWithoutSessions: $confirmedWorkshopsWithoutSessions,
            workshopsWithoutPaymentType: $workshopsWithoutPaymentType,
            duplicateStandIds: $duplicateStandIds,
        );
    }
}
