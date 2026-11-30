<?php

namespace App\Http\Controllers\Admin\Market;

use App\Http\Controllers\Controller;
use App\Models\Market;
use App\Modules\MarketManagement\UseCases\Market\CheckMarketReadinessUseCase;
use Illuminate\Http\JsonResponse;

class CheckMarketReadinessController extends Controller
{
    public function __invoke(Market $market, CheckMarketReadinessUseCase $checkReadiness): JsonResponse
    {
        $result = $checkReadiness($market);

        return response()->json([
            'confirmedSpotsWithoutStandId' => $result->confirmedSpotsWithoutStandId,
            'unsignedContracts' => $result->unsignedContracts,
            'unpaidInvoices' => $result->unpaidInvoices,
            'approvedApplications' => $result->approvedApplications,
            'waitlistedApplications' => $result->waitlistedApplications,
            'confirmedWorkshopsWithoutSessions' => $result->confirmedWorkshopsWithoutSessions,
            'workshopsWithoutPaymentType' => $result->workshopsWithoutPaymentType,
            'duplicateStandIds' => $result->duplicateStandIds,
            'isReady' => $result->isReady(),
            'hasIssues' => $result->hasIssues(),
        ]);
    }
}
